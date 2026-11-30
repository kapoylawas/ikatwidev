<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Pengajuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'province_id',
        'city_id',
        'name',
        'kta',
        'tgl_mutasi',
        'document',
        'tipe_document',
        'keterangan',
        'tujuan_mutasi',
        'dpc_mutasi',
        'status',
        'no_urut',
        'tipe_pindah',
        'keterangan_revisi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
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

    public function tujuan()
    {
        return $this->belongsTo(Province::class, 'tujuan_mutasi', 'id');
    }

    public function tujuanDpc()
    {
        return $this->belongsTo(City::class, 'dpc_mutasi', 'id');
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


    protected function document(): Attribute
    {
        return Attribute::make(
            get: fn($document) => asset('/storage/document/' . $document),
        );
    }

    /**
     * Terapkan mutasi yang disetujui ke data anggota (DPW/DPC tujuan).
     * Melempar exception jika tujuan belum lengkap, agar status "selesai"
     * tidak tersimpan tanpa benar-benar memindahkan anggota.
     */
    public function finalizeMutasi(): void
    {
        $user = User::find($this->user_id);
        if (!$user) {
            throw new \Exception("User dengan ID {$this->user_id} tidak ditemukan");
        }

        if (empty($this->tujuan_mutasi) || empty($this->dpc_mutasi)) {
            throw new \Exception('Tujuan mutasi (DPW dan DPC) wajib diisi sebelum status diubah menjadi Selesai.');
        }

        $user->province_id = $this->tujuan_mutasi;
        $user->city_id     = $this->dpc_mutasi;
        $user->save();

        // No urut = ID + 00 (misal: ID 5 -> 500); hanya diisi sekali
        if (empty($this->no_urut) || $this->no_urut === '0') {
            $this->update(['no_urut' => $this->id . '00']);
        }
    }
}
