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
        // Anggota hanya boleh mengubah biodatanya sendiri (admin boleh mengubah semua)
        $actor = auth()->user();
        if ($actor->id !== $biodata->id && !$actor->hasAnyRole(['admin', 'admin wilayah'])) {
            abort(403);
        }

        $request->validate(
            [
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|max:255|unique:users,email,' . $biodata->id,
                'nik'      => 'nullable|string|max:16|unique:users,nik,' . $biodata->id,
                'phone'    => 'nullable|string|max:30',
                'image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                'password' => 'nullable|string|min:6',
            ],
            [
                'name.required'  => 'Nama lengkap tidak boleh kosong',
                'email.required' => 'Email tidak boleh kosong',
                'email.email'    => 'Format email tidak valid',
                'email.unique'   => 'Email sudah digunakan oleh anggota lain',
                'nik.max'        => 'NIK maksimal 16 angka',
                'nik.unique'     => 'NIK sudah terdaftar pada anggota lain',
                'image.image'    => 'Foto profil harus berupa file gambar',
                'image.mimes'    => 'Foto profil harus berformat JPG, PNG, atau WEBP',
                'image.max'      => 'Ukuran foto profil maksimal 2MB',
                'password.min'   => 'Password minimal 6 karakter',
            ]
        );

        $data = [
            'name'                  => $request->name,
            'nik'                   => $request->nik,
            'email'                 => $request->email,
            'alamat'                => $request->alamat,
            'no_str'                => $request->no_str,
            'phone'                 => $request->phone,
            'tempat_lahir'          => $request->tempat_lahir,
            'tgl_lahir'             => $request->tgl_lahir,
            'lokasi_pekerjaan'      => $request->lokasi_pekerjaan,
            'status_anggota'        => $request->status_anggota,
            'pendidikan'            => $request->pendidikan,
            'nonlinear'             => $request->nonlinear,
            'kepegawaian'           => $request->kepegawaian,
            'bekerja'               => $request->bekerja,
            'istitusi'              => $request->istitusi,
            'almtistitusi'          => $request->almtistitusi,
            'alamat_tempat_bekerja' => $request->alamat_tempat_bekerja,
            'province_id'           => $request->province_id,
            'city_id'               => $request->city_id,
            'kelengkapan'           => 'true',
        ];

        if ($request->hasFile('image')) {
            if ($biodata->image) {
                Storage::disk('local')->delete('public/users/' . basename($biodata->image));
            }

            $image = $request->file('image');
            $image->storeAs('public/users', $image->hashName());
            $data['image'] = $image->hashName();
        }

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $biodata->update($data);

        //redirect
        return redirect()->route('account.biodatas.index');
    }
}
