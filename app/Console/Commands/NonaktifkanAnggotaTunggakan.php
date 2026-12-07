<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NonaktifkanAnggotaTunggakan extends Command
{
    protected $signature = 'anggota:nonaktifkan-tunggakan
        {--dari=2024 : Tahun awal yang diperiksa}
        {--sampai= : Tahun akhir yang diperiksa (default: tahun berjalan)}
        {--eksekusi : Benar-benar menonaktifkan. Tanpa opsi ini hanya mencetak daftar (dry-run)}
        {--tanpa-konfirmasi : Lewati pertanyaan konfirmasi (untuk penjadwalan otomatis)}
        {--csv= : Simpan daftar anggota terdampak ke file CSV}';

    protected $description = 'Nonaktifkan anggota yang tidak membayar iuran sama sekali pada rentang tahun (default 2024 s/d tahun berjalan)';

    public function handle(): int
    {
        $dari   = (int) $this->option('dari');
        $sampai = (int) ($this->option('sampai') ?: date('Y'));

        if ($dari > $sampai) {
            $this->error('Tahun awal tidak boleh lebih besar dari tahun akhir.');
            return self::FAILURE;
        }

        $years = range($dari, $sampai);

        // Tahun yang sudah dibayar (PAID), baik di kolom tahun transaksi maupun rincian (multi-tahun)
        $paid = [];
        $rows = DB::table('transactions')
            ->where('status', 'PAID')->whereNotNull('tahun')->whereIn('tahun', $years)
            ->get(['user_id', 'tahun']);
        foreach ($rows as $r) {
            $paid[$r->user_id][(int) $r->tahun] = true;
        }
        $rows = DB::table('transaction_details as d')
            ->join('transactions as t', 't.id', '=', 'd.transaction_id')
            ->where('t.status', 'PAID')->whereNotNull('d.tahun')->whereIn('d.tahun', $years)
            ->get(['t.user_id', 'd.tahun']);
        foreach ($rows as $r) {
            $paid[$r->user_id][(int) $r->tahun] = true;
        }

        // Anggota yang sedang punya invoice UNPAID (masih dalam proses bayar) tidak disentuh
        $pending = DB::table('transactions')->where('status', 'UNPAID')->pluck('user_id')->flip()->all();

        $kandidat = User::query()
            ->where('confirm', 'true')
            ->where(fn ($q) => $q->where('is_active', true)->orWhereNull('is_active'))
            ->where(fn ($q) => $q->whereNull('status_anggota')->orWhere('status_anggota', '!=', 'Anggota Kehormatan'))
            ->get(['id', 'name', 'no_anggota', 'email', 'status_anggota', 'province_id', 'city_id', 'created_at']);

        $terdampak = [];
        $dilewati  = 0;
        foreach ($kandidat as $u) {
            if (!empty($paid[$u->id])) {
                continue; // pernah membayar minimal satu tahun pada rentang
            }
            // Hanya anggota yang sudah terdaftar sejak tahun awal rentang. Anggota yang daftar
            // sesudahnya belum menjalani seluruh tahun, jadi tidak boleh dihitung menunggak.
            // (Anggota lama tanpa tanggal daftar dianggap sudah terdaftar sejak awal.)
            $rawDaftar = $u->getRawOriginal('created_at');
            if ($rawDaftar && (int) substr($rawDaftar, 0, 4) > $dari) {
                $dilewati++;
                continue;
            }
            if (isset($pending[$u->id])) {
                $dilewati++;
                continue;
            }
            $terdampak[] = $u;
        }

        $label = $dari === $sampai ? (string) $dari : "{$dari}-{$sampai}";
        $this->info("Anggota aktif diperiksa : {$kandidat->count()}");
        $this->info("Tidak membayar sama sekali pada {$label} : " . count($terdampak));
        $this->line("Dilewati (invoice UNPAID berjalan / daftar setelah {$dari}) : {$dilewati}");

        if ($csv = $this->option('csv')) {
            $fh = fopen($csv, 'w');
            fputcsv($fh, ['id', 'no_anggota', 'nama', 'email', 'status_anggota']);
            foreach ($terdampak as $u) {
                fputcsv($fh, [$u->id, $u->no_anggota, $u->name, $u->email, $u->status_anggota]);
            }
            fclose($fh);
            $this->info("Daftar disimpan ke {$csv}");
        }

        if (!$this->option('eksekusi')) {
            $this->warn('DRY-RUN: tidak ada anggota yang diubah. Tambahkan --eksekusi untuk menonaktifkan.');
            return self::SUCCESS;
        }

        if (!$this->option('tanpa-konfirmasi') && !$this->confirm('Nonaktifkan ' . count($terdampak) . ' anggota ini sekarang?')) {
            $this->warn('Dibatalkan.');
            return self::SUCCESS;
        }

        $catatan = "Otomatis: tidak membayar iuran tahun {$label}";
        $ids = array_map(fn ($u) => $u->id, $terdampak);
        foreach (array_chunk($ids, 500) as $chunk) {
            User::whereIn('id', $chunk)->update([
                'is_active'        => false,
                'alasan_nonaktif'  => User::ALASAN_NONAKTIF_IURAN,
                'tgl_nonaktif'     => now(),
                'catatan_nonaktif' => $catatan,
            ]);
        }

        $this->info(count($ids) . ' anggota dinonaktifkan (alasan: nonaktif_iuran).');
        return self::SUCCESS;
    }
}
