<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'province_id',
        'city_id',
        'invoice',
        'courier_name',
        'courier_service',
        'courier_cost',
        'weight',
        'grand_total',
        'status',
        'cek_ts',
        'reference',
        'tahun',
        'address',
        'keterangan',
    ];

    /**
     * transactionDetails
     *
     * @return void
     */
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * user
     *
     * @return void
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * province
     *
     * @return void
     */
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * city
     *
     * @return void
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    protected $appends = [
        'raw_created_at',
        'expires_at',
        'is_expired',
        'seconds_remaining',
    ];

    /**
     * Expire UNPAID transactions older than 24 hours (1440 minutes)
     * and cancel superseded UNPAID transactions where the dues are already PAID.
     */
    public static function expireOldUnpaidTransactions($userId = null)
    {
        $cutoff = \Carbon\Carbon::now()->subHours(24);
        
        // 1. Expire old UNPAID transactions (>24h)
        $query = self::where('status', 'UNPAID')
            ->where('created_at', '<=', $cutoff);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $query->update(['status' => 'EXPIRED']);

        // 2. Cancel active UNPAID transactions where the user already has a PAID record for the same year
        // Only inspect the few UNPAID records instead of looping through all historical paid records
        $unpaidQuery = self::where('status', 'UNPAID')->whereNotNull('tahun');
        if ($userId) {
            $unpaidQuery->where('user_id', $userId);
        }

        $unpaidTxs = $unpaidQuery->get(['id', 'user_id', 'tahun']);
        foreach ($unpaidTxs as $u) {
            $hasPaid = self::where('user_id', $u->user_id)
                ->where('tahun', $u->tahun)
                ->where('status', 'PAID')
                ->exists();

            if ($hasPaid) {
                self::where('id', $u->id)->update(['status' => 'CANCELLED']);
            }
        }
    }

    /**
     * Tandai transaksi sebagai PAID (idempotent) dan batalkan transaksi UNPAID lain
     * yang mencakup tahun-tahun yang sama.
     */
    public function markPaid(): void
    {
        if ($this->status !== 'PAID') {
            $this->status = 'PAID';
            $this->save();
        }

        $coveredYears = $this->transactionDetails()->pluck('tahun')->filter()->unique()->values()->all();
        if ($this->tahun && !in_array($this->tahun, $coveredYears)) {
            $coveredYears[] = $this->tahun;
        }

        if (!empty($coveredYears)) {
            self::where('user_id', $this->user_id)
                ->where('id', '!=', $this->id)
                ->where('status', 'UNPAID')
                ->where(function ($q) use ($coveredYears) {
                    $q->whereIn('tahun', $coveredYears)
                      ->orWhereHas('transactionDetails', function ($qd) use ($coveredYears) {
                          $qd->whereIn('tahun', $coveredYears);
                      });
                })
                ->update(['status' => 'CANCELLED']);
        }
    }

    /**
     * Cek status transaksi langsung ke Duitku. Jika ternyata sudah dibayar
     * (callback terlewat / terlambat), tandai PAID. Return true jika PAID.
     */
    public function syncWithGateway(): bool
    {
        if ($this->status === 'PAID') {
            return true;
        }

        if (!$this->invoice || !$this->reference) {
            return false;
        }

        // Cek ke Duitku paling sering sekali per 5 menit per transaksi (hindari beban & request berulang)
        if (!\Illuminate\Support\Facades\Cache::add('duitku_status_check_' . $this->id, 1, 300)) {
            return false;
        }

        try {
            $merchantCode = config('duitku.merchant_code');
            $apiKey       = config('duitku.merchant_key');
            $baseUrl      = config('duitku.sandbox_mode')
                ? \Duitku\Config::SANDBOX_API_URL
                : \Duitku\Config::PASSPORT_API_URL;

            // Timeout pendek: halaman tagihan tidak boleh menunggu Duitku yang lambat
            $response = \Illuminate\Support\Facades\Http::timeout(4)
                ->connectTimeout(3)
                ->asJson()
                ->post($baseUrl . '/webapi/api/merchant/transactionStatus', [
                    'merchantCode'    => $merchantCode,
                    'merchantOrderId' => $this->invoice,
                    'signature'       => md5($merchantCode . $this->invoice . $apiKey),
                ]);

            if ($response->successful() && (string) $response->json('statusCode') === '00') {
                $this->markPaid();
                return true;
            }
        } catch (\Throwable $e) {
            \Log::warning('Duitku status check gagal untuk ' . $this->invoice . ': ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Sinkronkan transaksi iuran milik user yang belum PAID (30 hari terakhir)
     * agar pembayaran yang callback-nya terlewat tetap terverifikasi.
     */
    public static function syncPendingForUser($userId, int $limit = 3): void
    {
        self::where('user_id', $userId)
            ->whereIn('status', ['UNPAID', 'EXPIRED', 'CANCELLED'])
            ->whereNotNull('reference')
            ->whereNotNull('tahun')
            ->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))
            ->latest()
            ->limit($limit)
            ->get()
            ->each(fn ($tx) => $tx->syncWithGateway());
    }

    /**
     * Check if a specific year is PAID by the user
     */
    public static function isYearPaid($userId, $year)
    {
        return self::where('user_id', $userId)
            ->where('status', 'PAID')
            ->where(function ($q) use ($year) {
                $q->where('tahun', $year)
                  ->orWhereHas('transactionDetails', function ($qd) use ($year) {
                      $qd->where('tahun', $year);
                  });
            })
            ->exists();
    }

    /**
     * Get unpaid years for a user (Tunggakan & Tahun Berjalan)
     * Kebijakan Penagihan 2026:
     * - Tunggakan tahun 2024 & 2025 ditangguhkan dan akan ditagihkan pada tahun 2027.
     * - Untuk tahun 2026, kewajiban penagihan aktif hanya tahun berjalan (2026).
     * - Mulai tahun 2027 dan seterusnya, seluruh tunggakan dari tahun-tahun sebelumnya akan ditagihkan.
     */
    public static function getUnpaidYears($user, $includeDeferred = false)
    {
        $currentYear = (int) date('Y');

        if ($user->status_anggota === 'Anggota Kehormatan') {
            return [];
        }

        // Tentukan tahun awal kewajiban iuran mengikuti tahun registrasi akun pengguna:
        // Jika created_at null (anggota migrasi lama), default ke 2024 (awal sistem iuran online IKATWI)
        $rawCreatedAt = $user->getRawOriginal('created_at') ?: $user->created_at;
        $registeredYear = $rawCreatedAt ? (int) \Carbon\Carbon::parse($rawCreatedAt)->format('Y') : 2024;
        
        // Minimal tahun 2024 sebagai awal mula sistem iuran daring IKATWI
        $startYear = max(2024, min($registeredYear, $currentYear));

        // Jika anggota memiliki histori transaksi PAID pada tahun yang lebih awal (misal migrasi data lama)
        $firstPaidYear = self::where('user_id', $user->id)
            ->where('status', 'PAID')
            ->whereNotNull('tahun')
            ->min('tahun');

        if ($firstPaidYear && (int) $firstPaidYear < $startYear) {
            $startYear = (int) $firstPaidYear;
        }

        // Jika tahun saat ini < 2027 dan includeDeferred tidak diaktifkan,
        // penagihan aktif hanya untuk tahun berjalan ($currentYear, yaitu 2026),
        // sedangkan tunggakan 2024 & 2025 ditangguhkan ke tahun 2027.
        if (!$includeDeferred && $currentYear < 2027) {
            $unpaidYears = [];
            if (!self::isYearPaid($user->id, $currentYear)) {
                $unpaidYears[] = $currentYear;
            }
            return $unpaidYears;
        }

        // Jika sudah masuk tahun 2027 atau includeDeferred = true, tagihkan seluruh tunggakan
        $unpaidYears = [];
        for ($y = $startYear; $y <= $currentYear; $y++) {
            if (!self::isYearPaid($user->id, $y)) {
                $unpaidYears[] = $y;
            }
        }

        return $unpaidYears;
    }

    /**
     * Get deferred unpaid years (tunggakan yang ditangguhkan ke tahun 2027)
     */
    public static function getDeferredUnpaidYears($user)
    {
        $currentYear = (int) date('Y');
        if ($currentYear >= 2027 || $user->status_anggota === 'Anggota Kehormatan') {
            return [];
        }

        $allUnpaid = self::getUnpaidYears($user, true);
        return array_values(array_filter($allUnpaid, fn ($y) => $y < $currentYear));
    }

    /**
     * createdAt
     *
     * @return Attribute
     */
    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value 
                ? \Carbon\Carbon::parse($value)->setTimezone('Asia/Jakarta')->translatedFormat('l, d F Y H:i') . ' WIB'
                : '-',
        );
    }

    public function getRawCreatedAtAttribute()
    {
        return $this->getRawOriginal('created_at') 
            ? \Carbon\Carbon::parse($this->getRawOriginal('created_at'))->toISOString() 
            : null;
    }

    public function getExpiresAtAttribute()
    {
        return $this->getRawOriginal('created_at') 
            ? \Carbon\Carbon::parse($this->getRawOriginal('created_at'))->addHours(24)->toISOString() 
            : null;
    }

    public function getIsExpiredAttribute()
    {
        if ($this->status === 'EXPIRED') return true;
        if ($this->status !== 'UNPAID') return false;

        if (!$this->getRawOriginal('created_at')) return false;

        return \Carbon\Carbon::parse($this->getRawOriginal('created_at'))->addHours(24)->isPast();
    }

    public function getSecondsRemainingAttribute()
    {
        if ($this->status !== 'UNPAID' || !$this->getRawOriginal('created_at')) {
            return 0;
        }

        $expiresAt = \Carbon\Carbon::parse($this->getRawOriginal('created_at'))->addHours(24);
        $diff = \Carbon\Carbon::now()->diffInSeconds($expiresAt, false);

        return $diff > 0 ? (int)$diff : 0;
    }
}
