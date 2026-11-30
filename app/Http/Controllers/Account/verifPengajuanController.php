<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Pengajuan;
use App\Models\Province;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class verifPengajuanController extends Controller
{
    public function index()
    {
        $verif = Pengajuan::when(request()->q, function ($verif) {
            $verif = $verif->where('name', 'like', '%' . request()->q . '%');
        })->with('province', 'city', 'tujuan', 'tujuanDpc')->latest()->paginate(10);

        return inertia('Account/VerifPengajuan/Index', [
            'verif' => $verif,
        ]);
    }

    public function edit(Pengajuan $verifPengajuan)
    {

        $provinces = Province::all();
        $cities = City::all();

        return inertia('Account/VerifPengajuan/Edit', [
            'verifPengajuan' => $verifPengajuan,
            'provinces' => $provinces,
            'cities' => $cities,
        ]);
    }

    public function show(Pengajuan $id)
    {
        $pengajuan = Pengajuan::findOrFail($id); // Adjust model name as needed

        return Inertia('Account/VerifPengajuan/Show', [
            'pengajuan' => $pengajuan
        ]);
    }

    public function update(Request $request, Pengajuan $verifPengajuan)
    {
        DB::beginTransaction();

        try {
            $verifPengajuan->update([
                'user_id'       => $request->user_id,
                'name'          => $request->name,
                'kta'           => $request->kta,
                'province_id'   => $request->province_id,
                'city_id'       => $request->city_id,
                'tgl_mutasi'    => $request->tgl_mutasi,
                'keterangan'    => $request->keterangan,
                'tujuan_mutasi' => $request->tujuan_mutasi,
                'dpc_mutasi'    => $request->dpc_mutasi,
                'status'        => $request->status,
                'no_urut'       => $request->no_urut,
                'keterangan_revisi' => $request->keterangan_revisi,
            ]);

            // Pindahkan anggota ke DPW/DPC tujuan HANYA JIKA status selesai
            if ($request->status === 'selesai') {
                $verifPengajuan->finalizeMutasi();
            }

            DB::commit();

            return redirect()->route('account.verifPengajuan.index')
                ->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }
}
