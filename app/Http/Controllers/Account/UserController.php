<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Province;
use App\Models\SuratStr;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Storage;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = auth()->user()->getRoleNames();
        $isAdmin = ($role[0] ?? '') == 'admin' || ($role[0] ?? '') == 'admin wilayah';

        $q = $request->q;
        $province_id = $request->province_id;
        $city_id = $request->city_id;
        $status_keaktifan = $request->status_keaktifan;

        if ($isAdmin) {
            $baseCountQuery = User::where('confirm', 'true');
            if ($province_id) {
                $baseCountQuery->where('province_id', $province_id);
            }
            if ($city_id) {
                $baseCountQuery->where('city_id', $city_id);
            }

            $totalCount = (clone $baseCountQuery)->count();
            $activeCount = (clone $baseCountQuery)->where(function ($query) {
                $query->where('is_active', true)->orWhereNull('is_active');
            })->count();
            $inactiveCount = (clone $baseCountQuery)->where('is_active', false)->count();

            $users = User::where('confirm', 'true')
                ->when($q, function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%")
                            ->orWhere('no_anggota', 'like', "%{$q}%")
                            ->orWhere('nik', 'like', "%{$q}%")
                            ->orWhere('phone', 'like', "%{$q}%");
                    });
                })
                ->when($province_id, function ($query) use ($province_id) {
                    $query->where('province_id', $province_id);
                })
                ->when($city_id, function ($query) use ($city_id) {
                    $query->where('city_id', $city_id);
                })
                ->when($status_keaktifan, function ($query) use ($status_keaktifan) {
                    if ($status_keaktifan === 'active') {
                        $query->where(function ($q) {
                            $q->where('is_active', true)->orWhereNull('is_active');
                        });
                    } elseif ($status_keaktifan === 'inactive') {
                        $query->where('is_active', false);
                    } elseif (array_key_exists($status_keaktifan, User::listAlasanNonaktif())) {
                        $query->where('is_active', false)->where('alasan_nonaktif', $status_keaktifan);
                    }
                })
                ->with('roles', 'province', 'city')
                ->orderBy('no_anggota', 'ASC')
                ->paginate(20)
                ->withQueryString();
        } else {
            $totalCount = 1;
            $activeCount = 1;
            $inactiveCount = 0;

            $users = User::where('id', auth()->user()->id)
                ->where('confirm', 'true')
                ->with('roles', 'province', 'city')
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $pendingCount = User::where('confirm', 'false')->count();
        $provinces = Province::orderBy('name', 'ASC')->get();
        $cities = $province_id
            ? City::where('province_id', $province_id)->orderBy('name', 'ASC')->get()
            : City::orderBy('name', 'ASC')->get();

        return inertia('Account/Users/Index', [
            'users' => $users,
            'provinces' => $provinces,
            'cities' => $cities,
            'pendingCount' => $pendingCount,
            'totalCount' => $totalCount,
            'activeCount' => $activeCount,
            'inactiveCount' => $inactiveCount,
            'alasanList' => User::listAlasanNonaktif(),
            'filters' => [
                'q' => $q,
                'province_id' => $province_id,
                'city_id' => $city_id,
                'status_keaktifan' => $status_keaktifan,
            ]
        ]);
    }

    public function verifikasiList(Request $request)
    {
        $role = auth()->user()->getRoleNames();
        $isAdmin = ($role[0] ?? '') == 'admin' || ($role[0] ?? '') == 'admin wilayah';

        if (!$isAdmin) {
            return redirect()->route('account.dashboard');
        }

        $q = $request->q;
        $province_id = $request->province_id;
        $city_id = $request->city_id;

        $users = User::where('confirm', 'false')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('nik', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->when($province_id, function ($query) use ($province_id) {
                $query->where('province_id', $province_id);
            })
            ->when($city_id, function ($query) use ($city_id) {
                $query->where('city_id', $city_id);
            })
            ->with('roles', 'province', 'city')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $provinces = Province::orderBy('name', 'ASC')->get();
        $cities = $province_id
            ? City::where('province_id', $province_id)->orderBy('name', 'ASC')->get()
            : City::orderBy('name', 'ASC')->get();

        return inertia('Account/Users/Verifikasi', [
            'users' => $users,
            'provinces' => $provinces,
            'cities' => $cities,
            'filters' => [
                'q' => $q,
                'province_id' => $province_id,
                'city_id' => $city_id,
            ]
        ]);
    }

    public function Create()
    {
        //get roles
        $roles = Role::all();
        $provinces = Province::all();
        $cities = City::all();

        $maxuser = User::count();


        //return inertia
        return inertia('Account/Users/Create', [
            'roles' => $roles,
            'provinces' => $provinces,
            'cities' => $cities,
            'maxuser' => $maxuser
        ]);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        /**
         * Validate request
         */
        //set validation
        $request->validate(
            [
                'email'     => 'required|email|unique:users',
                'name'      => 'required',
                'province_id'      => 'required',
                'city_id'      => 'required',
                'nik'      => 'required|max:16|min:16',
                'alamat'      => 'required',
                'password'  => 'required|confirmed',
            ],
            [
                'name.required' => 'name tidak boleh kosong',
                'province_id.required' => 'DPW tidak boleh kosong',
                'city_id.required' => 'DPC tidak boleh kosong',
                'nik.required' => 'nik tidak boleh kosong',
                'nik.max' => 'nik harus 16 angka',
                'nik.min' => 'nik harus 16 angka',
                'email.required' => 'email tidak boleh kosong',
                'email.email' => 'email harus format EMAIL',
                'email.unique' => 'email sudah terdaftar',
                'alamat.required' => 'alamat tidak boleh kosong',
                'password.required' => 'password tidak boleh kosong',
                'password.confirmed' => 'password harus sama',
            ]
        );

        //upload image
        $image = $request->file('image');
        $image->storeAs('public/users', $image->hashName());

        /**
         * Create user
         */
        //insert data user
        $user = User::create([
            'name'        => $request->name,
            'province_id' => $request->province_id,
            'city_id'     => $request->city_id,
            'no_anggota'  => User::generateNextNoAnggota(),
            'nik'         => $request->nik,
            'email'       => $request->email,
            'alamat'      => $request->alamat,
            'kelengkapan' => 'false',
            'password'    => bcrypt($request->password),
            'image'       => $image->hashName()
        ]);

        //assign roles to user
        $user->assignRole($request->roles);

        //redirect
        return redirect()->route('account.users.index');
    }

    public function edit($id)
    {

        //get user
        $user = User::with('roles')->findOrFail($id);

        //get roles
        $roles = Role::all();
        $provinces = Province::all();
        $cities = City::all();

        return inertia('Account/Users/Edit', [
            'user' => $user,
            'roles' => $roles,
            'provinces' => $provinces,
            'cities' => $cities
        ]);
    }

    public function verifikasiAnggota($id)
    {

        //get user
        $user = User::with('roles')->findOrFail($id);

        //get roles
        $roles = Role::all();
        $provinces = Province::all();
        $cities = City::all();

        return inertia('Account/Users/VerifikasiAnggota', [
            'user' => $user,
            'roles' => $roles,
            'provinces' => $provinces,
            'cities' => $cities
        ]);
    }

    public function update(Request $request, User $user)
    {
        /**
         * validate request
         */
        $this->validate(
            $request,
            [
                'name'         => 'required|string|max:255',
                'email'        => 'required|email|unique:users,email,' . $user->id,
                'province_id'  => 'required',
                'city_id'      => 'required',
                'nik'          => 'nullable|string|max:16',
                'phone'        => 'nullable|string|max:30',
                'password'     => 'nullable|confirmed|min:6',
                'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ],
            [
                'name.required'        => 'Nama lengkap tidak boleh kosong',
                'email.required'       => 'Alamat email tidak boleh kosong',
                'email.email'          => 'Format email tidak valid',
                'email.unique'         => 'Alamat email sudah digunakan oleh pengguna lain',
                'province_id.required' => 'DPW (Provinsi) tidak boleh kosong',
                'city_id.required'     => 'DPC (Kota/Kab) tidak boleh kosong',
                'password.confirmed'   => 'Konfirmasi password baru tidak cocok',
                'password.min'         => 'Password baru minimal 6 karakter',
                'image.image'          => 'Berkas foto profil harus berupa file gambar',
                'image.max'            => 'Ukuran foto profil maksimal 2MB',
            ]
        );

        $updateData = [
            'name'           => $request->name,
            'province_id'    => $request->province_id,
            'city_id'        => $request->city_id,
            'nik'            => $request->nik,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'alamat'         => $request->alamat,
            'pendidikan'     => $request->pendidikan,
            'istitusi'       => $request->istitusi,
            'no_str'         => $request->no_str,
            'confirm'        => 'true',
            'status_anggota' => $request->status_anggota,
            'date_exprd'     => $request->date_exprd,
        ];

        // Handle image upload properly (whether password is changed or not)
        if ($request->hasFile('image')) {
            if ($user->image) {
                Storage::disk('local')->delete('public/users/' . basename($user->image));
            }

            $image = $request->file('image');
            $image->storeAs('public/users', $image->hashName());
            $updateData['image'] = $image->hashName();
        }

        // Handle password update if filled
        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        $user->update($updateData);

        // Sync roles if provided
        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        //redirect
        return redirect()->route('account.users.index');
    }

    public function ceAktiv()
    {
        $user = User::whereNull('status_aktif')->get();

        $data = [];

        foreach ($user as $u) {
            if (strtotime(date('Y-m-d')) >= strtotime($u->date_exprd)) {
                $data[] = $u->id;
            }
        }

        // dd($data);

        User::whereIn('id', $data)->update(['status_aktif' => 1]);


        return 'berhasil';
    }

    public function ceAktistr()
    {
        $user = SuratStr::whereNull('status_aktif')->get();

        $data = [];

        foreach ($user as $u) {
            if (strtotime(date('Y-m-d')) >= strtotime($u->date_end)) {
                $data[] = $u->id;
            }
        }

        // dd($data);

        SuratStr::whereIn('id', $data)->update(['status_aktif' => 1]);


        return 'berhasil';
    }

    public function destroy($id)
    {
        //find user
        $user = User::findOrFail($id);

        //delete user
        $user->delete();

        //redirect
        return redirect()->route('account.users.index');
    }

    public function updateVerifikasiAnggota(Request $request, $user)
    {
        if (!($user instanceof User)) {
            $user = User::findOrFail($user);
        }

        $noAnggota = $user->no_anggota ?: User::generateNextNoAnggota();

        $user->update([
            'name'       => $request->name ?: $user->name,
            'confirm'    => 'true',
            'no_anggota' => $noAnggota,
        ]);

        //redirect
        return redirect()->route('account.users.verifikasi');
    }

    /**
     * Verifikasi massal pendaftar baru: terbitkan nomor anggota untuk semua ID terpilih.
     */
    public function verifikasiMassal(Request $request)
    {
        $role = auth()->user()->getRoleNames()[0] ?? '';
        if (!in_array($role, ['admin', 'admin wilayah'])) {
            abort(403);
        }

        $request->validate([
            'ids'   => 'required|array|min:1|max:100',
            'ids.*' => 'integer',
        ]);

        $users = User::where('confirm', 'false')->whereIn('id', $request->ids)->orderBy('id')->get();

        foreach ($users as $user) {
            $user->update([
                'confirm'    => 'true',
                'no_anggota' => $user->no_anggota ?: User::generateNextNoAnggota(),
            ]);
        }

        return redirect()->route('account.users.verifikasi')
            ->with('success', $users->count() . ' pendaftar berhasil diverifikasi dan nomor anggota diterbitkan.');
    }

    /**
     * Nonaktifkan anggota dengan alasan seragam (Permintaan Sendiri, Pelanggaran, Cuti, Nonaktif Iuran, Meninggal Dunia)
     */
    public function deactivate(Request $request, $id)
    {
        $role = auth()->user()->getRoleNames();
        $isAdmin = ($role[0] ?? '') == 'admin' || ($role[0] ?? '') == 'admin wilayah';

        if (!$isAdmin) {
            return redirect()->route('account.dashboard')->with('error', 'Akses tidak diizinkan.');
        }

        $request->validate([
            'alasan_nonaktif'  => 'required|in:permintaan_sendiri,pelanggaran,cuti,nonaktif_iuran,meninggal_dunia',
            'catatan_nonaktif' => 'nullable|string|max:500',
        ], [
            'alasan_nonaktif.required' => 'Harap pilih salah satu alasan penonaktifan.',
            'alasan_nonaktif.in'       => 'Pilihan alasan penonaktifan tidak valid.',
        ]);

        $user = User::findOrFail($id);

        // Jangan izinkan menonaktifkan akun sendiri
        if ($user->id === auth()->user()->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update([
            'is_active'        => false,
            'alasan_nonaktif'  => $request->alasan_nonaktif,
            'tgl_nonaktif'     => now(),
            'catatan_nonaktif' => $request->catatan_nonaktif,
        ]);

        $alasanLabel = User::listAlasanNonaktif()[$request->alasan_nonaktif] ?? $request->alasan_nonaktif;

        return redirect()->back()->with('success', "Anggota {$user->name} berhasil dinonaktifkan dengan alasan: {$alasanLabel}.");
    }

    /**
     * Re-registrasi / Aktifkan kembali anggota (SOP Re-Registrasi untuk nomor 1-4, selain Meninggal Dunia)
     */
    public function reactivate(Request $request, $id)
    {
        $role = auth()->user()->getRoleNames();
        $isAdmin = ($role[0] ?? '') == 'admin' || ($role[0] ?? '') == 'admin wilayah';

        if (!$isAdmin) {
            return redirect()->route('account.dashboard')->with('error', 'Akses tidak diizinkan.');
        }

        $user = User::findOrFail($id);

        // SOP: Meninggal Dunia bersifat permanen dan tidak dapat diaktifkan kembali
        if ($user->alasan_nonaktif === User::ALASAN_MENINGGAL_DUNIA) {
            return redirect()->back()->with('error', 'Anggota dengan status Meninggal Dunia bersifat permanen dan tidak dapat diaktifkan kembali.');
        }

        $user->update([
            'is_active'        => true,
            'alasan_nonaktif'  => null,
            'tgl_nonaktif'     => null,
            'catatan_nonaktif' => null,
        ]);

        return redirect()->back()->with('success', "Keanggotaan {$user->name} berhasil diaktifkan kembali (Re-Registrasi).");
    }
}
