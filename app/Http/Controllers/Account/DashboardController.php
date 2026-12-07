<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Sig;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        // jumlah transaction
        $unpaid = Transaction::where('status', 'UNPAID')->count();
        $paid = Transaction::where('status', 'PAID')->count();
        $expired = Transaction::where('status', 'EXPIRED')->count();
        $cancelled  = Transaction::where('status', 'CANCELLED')->count();
        $user = User::count();
        $pns = User::where('kepegawaian', 'PNS')->count();
        $swasta = User::where('kepegawaian', 'Swasta')->count();
        $kontrak = User::where('kepegawaian', 'BLU/KONTRAK')->count();
        $pppk = User::where('kepegawaian', 'PPPK')->count();
        $belumBekerja = User::where('kepegawaian', 'Belum Bekerja')->count();
        $politeknikArutalaJohanaHendarto = User::where('istitusi', 'POLITEKNIK ARUTALA JOHANA HENDARTO')->count();
        $politeknikBentaraCitraBangsa = User::where('istitusi', 'POLITEKNIK BENTARA CITRA BANGSA')->count();
        $universitasMuhammadiyahJakarta = User::whereIn('istitusi', [
            'UNIVERSITAS MUHAMMADIYAH JAKARTA',
            'Universitas Muhammadiyah Jakarta'
        ])->count();
        $poltekesKemenkesSurakarta = User::whereIn('istitusi', [
            'POLTEKKES KEMENKES SURAKARTA',
            'Poltekes Kemenkes Surakarta',
            'Poltekkes Kemenkes Surakarta'
        ])->count();
        $politeknikAlIslamBandung = User::whereIn('istitusi', [
            'POLITEKNIK AL ISLAM BANDUNG',
            'Politeknik AL Islam Bandung',
            'Politeknik Al Islam Bandung'
        ])->count();
        $universitasMercubaktijaya = User::whereIn('istitusi', [
            'UNIVERSITAS MERCUBAKTIJAYA',
            'Stikes Mercubaktijaya Padang',
            'Universitas Mercubaktijaya'
        ])->count();
        $akademiTerapiWicaraYayasanBinaWicaraJakarta = User::whereIn('istitusi', [
            'Akademi Terapi Wicara Yayasan Bina Wicara Jakarta',
            'ATW-YBW',
            'ATW Jakarta',
            'ATW JAKARTA',
        ])->count();
        $stikesMercubaktijayaPadang = $universitasMercubaktijaya;
        $lainLain = User::where(function ($q) {
            $q->where('istitusi', 'Lain-Lain')
              ->orWhere(function ($sub) {
                  $sub->whereNotIn('istitusi', [
                      'POLITEKNIK ARUTALA JOHANA HENDARTO',
                      'POLITEKNIK BENTARA CITRA BANGSA',
                      'UNIVERSITAS MUHAMMADIYAH JAKARTA',
                      'Akademi Terapi Wicara Yayasan Bina Wicara Jakarta',
                      'ATW-YBW',
                      'ATW Jakarta',
                      'ATW JAKARTA',
                      'Universitas Muhammadiyah Jakarta',
                      'POLTEKKES KEMENKES SURAKARTA',
                      'Poltekes Kemenkes Surakarta',
                      'Poltekkes Kemenkes Surakarta',
                      'POLITEKNIK AL ISLAM BANDUNG',
                      'Politeknik AL Islam Bandung',
                      'Politeknik Al Islam Bandung',
                      'UNIVERSITAS MERCUBAKTIJAYA',
                      'Stikes Mercubaktijaya Padang',
                      'Universitas Mercubaktijaya',
                  ])
                  ->whereNotNull('istitusi')
                  ->where('istitusi', '!=', '');
              });
        })->count();
        $klinikSwasta = User::where('bekerja', 'Klinik Swasta')->count();
        $rumahSakitSwasta = User::where('bekerja', 'Rumah Sakit Swasta')->count();
        $rumahSakitUmumPusat = User::where('bekerja', 'Rumah Sakit Umum Pusat')->count();
        $rumahSakitUmumDaerah = User::where('bekerja', 'Rumah Sakit Umum Daerah')->count();
        $rumahSakitMiliter = User::where('bekerja', 'Rumah Sakit Militer')->count();
        $rumahSakitKhusus = User::where('bekerja', 'Rumah Sakit Khusus')->count();
        $puskesmas = User::where('bekerja', 'Puskesmas')->count();
        $sekolahLuarBiasa = User::where('bekerja', 'Sekolah Luar Biasa')->count();
        $perguruanTinggi = User::where('bekerja', 'Perguruan Tinggi')->count();
        $belum_bekerja = User::where('bekerja', 'Belum Bekerja')->count();
        $freelance = User::where('bekerja', 'Freelance')->count();
        $lainnya = User::where('bekerja', 'Lainnya')->count();
        $D3 = User::where('pendidikan', 'D3')->count();
        $D4 = User::where('pendidikan', 'D4')->count();
        $S2 = User::where('pendidikan', 'S2 (Magister Terapi Wicara)')->count();
        $S3 = User::where('pendidikan', 'S3 (Doktor Terapi Wicara)')->count();

        $countSIP = DB::table('users')
            ->join('surat_sips', 'users.id', '=', 'surat_sips.user_id')
            ->distinct()
            ->count('users.id');

        $countSTR = DB::table('users')
            ->join('surat_strs', 'users.id', '=', 'surat_strs.user_id')
            ->distinct()
            ->count('users.id');

        $kelengkapan = User::where('kelengkapan', 'true')->count();

        $countNoSIP = DB::table('users')
            ->leftJoin('surat_sips', 'users.id', '=', 'surat_sips.user_id')
            ->whereNull('surat_sips.id')
            ->count('users.id');

        $countNoSTR = DB::table('users')
            ->leftJoin('surat_strs', 'users.id', '=', 'surat_strs.user_id')
            ->whereNull('surat_strs.id')
            ->count('users.id');


        $currentYear = Carbon::now()->year;

        $paidUsersCount = User::whereHas('transactions', function ($query) use ($currentYear) {
            $query->whereIn('status', ['PAID', 'paid'])
                ->where('tahun', $currentYear);
        })->count();

        $unpaidUsersCount = User::whereDoesntHave('transactions', function ($query) use ($currentYear) {
            $query->whereIn('status', ['PAID', 'paid'])
                ->where('tahun', $currentYear);
        })->count();

        $totalUserAktif = User::where('confirm', 'true')->count();

        $currentYear = date('Y');

        // Cek apakah user sudah memiliki SIG untuk tahun INI
        $sig = Sig::where('user_id', auth()->user()->id)
            ->where('tahun', $currentYear) // FILTER BY CURRENT YEAR
            ->first();

        // Debug lebih detail
        Log::info('SIG Debug Current Year:', [
            'user_id' => auth()->user()->id,
            'current_year' => $currentYear,
            'sig_found' => !is_null($sig),
            'sig_details' => $sig ? [
                'id' => $sig->id,
                'tahun' => $sig->tahun,
                'status' => $sig->status,
                'match_current_year' => $sig->tahun == $currentYear,
            ] : null,
        ]);

        // Ambil semua data SIG untuk riwayat
        $allSigs = Sig::where('user_id', auth()->user()->id)
            ->orderBy('tahun', 'desc')
            ->get();

        $searchString = request()->q;

        $pengajuans = Sig::whereHas('user', function ($query) use ($searchString) {
            $query->where('name', 'like', '%' . $searchString . '%');
        })
            ->with(['user' => function ($query) use ($searchString) {
                $query->where('name', 'like', '%' . $searchString . '%');
            }])->where('user_id', auth()->user()->id)->latest()->paginate(10);

        $pengajuans->appends(['q' => request()->q]);

        $tahun = date('Y');
        $transactions = Transaction::with(['user', 'transactionDetails'])
            ->where('user_id', auth()->user()->id)
            ->where('cek_ts', 1)
            ->orderBy('id', 'desc')
            ->get();

        $statusAnggota = User::where('id', auth()->user()->id)->first();
        $biodata = User::where('id', auth()->user()->id)->with('province', 'city')->first();

        $usersCountByProvincebyBekerja = DB::table('provinces')
            ->leftJoin('users', 'provinces.id', '=', 'users.province_id')
            ->select(
                'provinces.name as province_name',
                DB::raw('SUM(CASE WHEN users.bekerja = "klinikSwasta" THEN 1 ELSE 0 END) as klinik_swasta'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Rumah Sakit Swasta" THEN 1 ELSE 0 END) as rumah_sakit_swasta'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Rumah Sakit Umum Pusat" THEN 1 ELSE 0 END) as rumah_sakit_umum_pusat'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Rumah Sakit Umum Daerah" THEN 1 ELSE 0 END) as rumah_sakit_umum_daerah'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Rumah Sakit Militer" THEN 1 ELSE 0 END) as rumah_sakit_militer'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Rumah Sakit Khusus" THEN 1 ELSE 0 END) as rumah_sakit_khusus'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Puskesmas" THEN 1 ELSE 0 END) as puskesmas_count'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Sekolah Luar Biasa" THEN 1 ELSE 0 END) as sekolah_luar_biasa'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Perguruan Tinggi" THEN 1 ELSE 0 END) as perguruan_tinggi'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Belum Bekerja" THEN 1 ELSE 0 END) as belum_bekerja'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Freelance" THEN 1 ELSE 0 END) as freelance'),
                DB::raw('SUM(CASE WHEN users.bekerja = "Lainnya" THEN 1 ELSE 0 END) as lainnya')
            )
            ->groupBy('provinces.id')
            ->get();


        // jumlah transaksi user
        $unpaiduser = Transaction::where('status', 'UNPAID')->where('user_id', auth()->user()->id)->count();
        $paiduser = Transaction::where('status', 'PAID')->where('user_id', auth()->user()->id)->count();
        $expireduser = Transaction::where('status', 'EXPIRED')->where('user_id', auth()->user()->id)->count();
        $cancelleduser  = Transaction::where('status', 'CANCELLED')->where('user_id', auth()->user()->id)->count();

        $usersCountByProvince = DB::table('provinces')
            ->leftJoin('users', 'provinces.id', '=', 'users.province_id')
            ->select('provinces.name as province_name', DB::raw('count(users.id) as user_count'))
            ->groupBy('provinces.id')
            ->get();

        Transaction::expireOldUnpaidTransactions(auth()->user()->id);

        $currentUser = auth()->user();
        $isAnggotaKehormatan = $currentUser->status_anggota === 'Anggota Kehormatan';
        $currentYearDue = (int) date('Y');

        $annualAmount = ($currentUser->status_anggota === 'Anggota Baru' || $currentUser->status_anggota === 'Anggota Muda') ? 100000 : 300000;

        // Multi-year unpaid dues calculation (tunggakan masa lalu + tahun berjalan)
        $unpaidYears = Transaction::getUnpaidYears($currentUser);
        $deferredYears = Transaction::getDeferredUnpaidYears($currentUser);
        $hasUnpaidDue = count($unpaidYears) > 0;
        $totalArrears = count($unpaidYears) * $annualAmount;

        // Tentukan tahun tagihan utama (jika ada tunggakan masa lalu, fokuskan ke tahun yang belum dibayar)
        $targetYear = $hasUnpaidDue ? $unpaidYears[0] : $currentYearDue;

        $currentTx = Transaction::where('user_id', $currentUser->id)
            ->where('tahun', $targetYear)
            ->latest()
            ->first();

        $currentCart = \App\Models\Cart::where('user_id', $currentUser->id)
            ->where('tahun', $targetYear)
            ->first();

        $dueStatus = 'UNPAID_NO_CART';
        if ($isAnggotaKehormatan) {
            $dueStatus = 'EXEMPT';
        } elseif (!$hasUnpaidDue) {
            $dueStatus = 'PAID';
        } elseif ($currentTx && $currentTx->status === 'PAID') {
            $dueStatus = 'PAID';
        } elseif ($currentTx && $currentTx->status === 'UNPAID') {
            $dueStatus = 'UNPAID_PENDING';
        } elseif ($currentCart) {
            $dueStatus = 'IN_CART';
        } elseif ($currentTx && $currentTx->status === 'EXPIRED') {
            $dueStatus = 'EXPIRED';
        }

        $activeDue = [
            'tahun'               => $targetYear,
            'amount'              => $hasUnpaidDue && count($unpaidYears) > 1 ? $totalArrears : $annualAmount,
            'annualAmount'        => $annualAmount,
            'totalArrears'        => $totalArrears,
            'status'              => $dueStatus,
            'isAnggotaKehormatan' => $isAnggotaKehormatan,
            'hasUnpaidDue'        => $hasUnpaidDue,
            'unpaidYears'         => $unpaidYears,
            'deferredYears'       => $deferredYears,
            'hasMultipleDues'     => count($unpaidYears) > 1,
            'activeInvoice'       => $dueStatus === 'UNPAID_PENDING' && $currentTx ? [
                'invoice'           => $currentTx->invoice,
                'reference'         => $currentTx->reference,
                'grand_total'       => $currentTx->grand_total,
                'raw_created_at'    => $currentTx->raw_created_at,
                'expires_at'        => $currentTx->expires_at,
                'seconds_remaining' => $currentTx->seconds_remaining,
            ] : null,
        ];

        $isCurrentYearPaid = Transaction::isYearPaid($currentUser->id, $currentYearDue);
        $isPaid = $isAnggotaKehormatan || $isCurrentYearPaid;
        $canShowSigCard = $isPaid && $sig && $sig->status === 'approved';

        return inertia('Account/Dashboard/Index', [
            'count' => [
                'unpaid'    => $unpaid,
                'paid'      => $paid,
                'expired'   => $expired,
                'cancelled' => $cancelled,
                'unpaiduser' => $unpaiduser,
                'paiduser' => $paiduser,
                'expireduser' => $expireduser,
                'cancelleduser' => $cancelleduser,
                'user' => $user,
                'pns' => $pns,
                'swasta' => $swasta,
                'kontrak' => $kontrak,
                'pppk' => $pppk,
                'belumBekerja' => $belumBekerja,
                'politeknikArutalaJohanaHendarto' => $politeknikArutalaJohanaHendarto,
                'politeknikBentaraCitraBangsa' => $politeknikBentaraCitraBangsa,
                'universitasMuhammadiyahJakarta' => $universitasMuhammadiyahJakarta,
                'poltekesKemenkesSurakarta' => $poltekesKemenkesSurakarta,
                'politeknikAlIslamBandung' => $politeknikAlIslamBandung,
                'universitasMercubaktijaya' => $universitasMercubaktijaya,
                'akademiTerapiWicaraYayasanBinaWicaraJakarta' => $akademiTerapiWicaraYayasanBinaWicaraJakarta,
                'stikesMercubaktijayaPadang' => $stikesMercubaktijayaPadang,
                'lainLain' => $lainLain,
                'klinikSwasta' => $klinikSwasta,
                'rumahSakitSwasta' => $rumahSakitSwasta,
                'rumahSakitUmumPusat' => $rumahSakitUmumPusat,
                'rumahSakitUmumDaerah' => $rumahSakitUmumDaerah,
                'rumahSakitMiliter' => $rumahSakitMiliter,
                'rumahSakitKhusus' => $rumahSakitKhusus,
                'puskesmas' => $puskesmas,
                'sekolahLuarBiasa' => $sekolahLuarBiasa,
                'perguruanTinggi' => $perguruanTinggi,
                'belum_bekerja' => $belum_bekerja,
                'freelance' => $freelance,
                'lainnya' => $lainnya,
                'D3' => $D3,
                'D4' => $D4,
                'S2' => $S2,
                'S3' => $S3,
                'countSIP' => $countSIP,
                'countSTR' => $countSTR,
                'kelengkapan' => $kelengkapan,
                'paidUsersCount' => $paidUsersCount,
                'unpaidUsersCount' => $unpaidUsersCount,
                'totalUserAktif' => $totalUserAktif,
            ],
            'usersCountByProvince' => $usersCountByProvince,
            'usersCountByProvincebyBekerja' => $usersCountByProvincebyBekerja,
            'transactions' => $transactions,
            'statusAnggota' => $statusAnggota,
            'biodata' => $biodata,
            'pengajuans' => $pengajuans,
            'sig' => $sig, // SIG untuk tahun INI
            'allSigs' => $allSigs, // Semua riwayat SIG
            'user' => auth()->user(),
            'activeDue' => $activeDue,
            'isPaid' => $isPaid,
            'isAnggotaKehormatan' => $isAnggotaKehormatan,
            'canShowSigCard' => $canShowSigCard,
            'currentYear' => (string) $currentYearDue,
        ]);
    }
}
