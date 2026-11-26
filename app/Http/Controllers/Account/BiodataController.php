<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Province;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BiodataController extends Controller
{
    public function index()
    {

        $biodata = User::where('id', auth()->user()->id)
            ->with(['province', 'city', 'suratStrs' => function ($q) {
                $q->orderByDesc('date_end')->orderByDesc('id');
            }])
            ->first();

        if ($biodata && empty($biodata->no_str)) {
            $latestStr = $biodata->suratStrs->first();
            if ($latestStr && !empty($latestStr->no_str)) {
                $biodata->no_str = $latestStr->no_str;
                User::where('id', $biodata->id)->update(['no_str' => $latestStr->no_str]);
            }
        }

        $tahun = date('Y');
        $transactions = Transaction::with('user', 'transactionDetails')
            ->where('user_id', auth()->user()->id)
            ->where('cek_ts', 1)
            ->where(function ($q) use ($tahun) {
                $q->where('tahun', $tahun)
                  ->orWhereHas('transactionDetails', function ($qd) use ($tahun) {
                      $qd->where('tahun', $tahun);
                  });
            })->get();
        $statusAnggota = User::where('id', auth()->user()->id)->first();

        //return inertia
        return inertia('Account/Biodatas/Index', [
            'biodata' => $biodata,
            'transactions' => $transactions,
            'statusAnggota' => $statusAnggota,
        ]);
    }

    public function edit($id)
    {
        //get user
        $biodata = User::with(['roles', 'suratStrs' => function ($q) {
            $q->orderByDesc('date_end')->orderByDesc('id');
        }])->findOrFail($id);

        if (empty($biodata->no_str)) {
            $latestStr = $biodata->suratStrs->first();
            if ($latestStr && !empty($latestStr->no_str)) {
                $biodata->no_str = $latestStr->no_str;
            }
        }

        //get roles
        $provinces = Province::all();
        $cities = City::all();

        return inertia('Account/Biodatas/Edit', [
            'biodata' => $biodata,
            'provinces' => $provinces,
            'cities' => $cities
        ]);
    }

    public function update(Request $request, User $biodata)
    {

        if ($request->file('image')) {
            //remove old image
            Storage::disk('local')->delete('public/users/' . basename($biodata->image));

            // upload new image
            $image = $request->file('image');
            $image->storeAs('public/users', $image->hashName());

            $biodata->update([
                'name'      => $request->name,
                'nik'      => $request->nik,
                'email'     => $request->email,
                'alamat'     => $request->alamat,
                'no_str'     => $request->no_str,
                'phone'     => $request->phone,
                'tempat_lahir'     => $request->tempat_lahir,
                'tgl_lahir'     => $request->tgl_lahir,
                'lokasi_pekerjaan'     => $request->lokasi_pekerjaan,
                'status_anggota'     => $request->status_anggota,
                'pendidikan'     => $request->pendidikan,
                'nonlinear'     => $request->nonlinear,
                'kepegawaian'     => $request->kepegawaian,
                'bekerja'     => $request->bekerja,
                'istitusi'     => $request->istitusi,
                'almtistitusi'     => $request->almtistitusi,
                'alamat_tempat_bekerja'     => $request->alamat_tempat_bekerja,
                'province_id'      => $request->province_id,
                'city_id'      => $request->city_id,
                'kelengkapan'     => 'true',
                'image' => $image->hashName(),
            ]);
        }

        $biodata->update([
            'name'      => $request->name,
            'nik'      => $request->nik,
            'email'     => $request->email,
            'alamat'     => $request->alamat,
            'no_str'     => $request->no_str,
            'phone'     => $request->phone,
            'tempat_lahir'     => $request->tempat_lahir,
            'tgl_lahir'     => $request->tgl_lahir,
            'lokasi_pekerjaan'     => $request->lokasi_pekerjaan,
            'status_anggota'     => $request->status_anggota,
            'pendidikan'     => $request->pendidikan,
            'nonlinear'     => $request->nonlinear,
            'kepegawaian'     => $request->kepegawaian,
            'bekerja'     => $request->bekerja,
            'istitusi'     => $request->istitusi,
            'almtistitusi'     => $request->almtistitusi,
            'alamat_tempat_bekerja'     => $request->alamat_tempat_bekerja,
            'province_id'      => $request->province_id,
            'city_id'      => $request->city_id,
            'kelengkapan'     => 'true',
        ]);

        if ($request->password == '') {

            $biodata->update([
                'name'      => $request->name,
                'nik'      => $request->nik,
                'email'     => $request->email,
                'alamat'     => $request->alamat,
                'no_str'     => $request->no_str,
                'phone'     => $request->phone,
                'tempat_lahir'     => $request->tempat_lahir,
                'tgl_lahir'     => $request->tgl_lahir,
                'lokasi_pekerjaan'     => $request->lokasi_pekerjaan,
                'status_anggota'     => $request->status_anggota,
                'pendidikan'     => $request->pendidikan,
                'nonlinear'     => $request->nonlinear,
                'kepegawaian'     => $request->kepegawaian,
                'bekerja'     => $request->bekerja,
                'istitusi'     => $request->istitusi,
                'almtistitusi'     => $request->almtistitusi,
                'alamat_tempat_bekerja'     => $request->alamat_tempat_bekerja,
                'province_id'      => $request->province_id,
                'city_id'      => $request->city_id,
                'kelengkapan'     => 'true',
            ]);
        } else {

            $biodata->update([
                'name'      => $request->name,
                'nik'      => $request->nik,
                'email'     => $request->email,
                'alamat'     => $request->alamat,
                'no_str'     => $request->no_str,
                'phone'     => $request->phone,
                'tempat_lahir'     => $request->tempat_lahir,
                'tgl_lahir'     => $request->tgl_lahir,
                'lokasi_pekerjaan'     => $request->lokasi_pekerjaan,
                'status_anggota'     => $request->status_anggota,
                'pendidikan'     => $request->pendidikan,
                'nonlinear'     => $request->nonlinear,
                'kepegawaian'     => $request->kepegawaian,
                'bekerja'     => $request->bekerja,
                'istitusi'     => $request->istitusi,
                'almtistitusi'     => $request->almtistitusi,
                'alamat_tempat_bekerja'     => $request->alamat_tempat_bekerja,
                'province_id'      => $request->province_id,
                'kelengkapan'     => 'true',
                'city_id'      => $request->city_id,
                'password' => bcrypt($request->password)
            ]);
        }

        //redirect
        return redirect()->route('account.biodatas.index');
    }
}
