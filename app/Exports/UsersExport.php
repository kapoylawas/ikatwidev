<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class UsersExport implements FromView, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        $data = User::where('confirm', 'true')
            ->with('province', 'city')
            ->orderBy('no_anggota', 'ASC')
            ->get();

        return view('user', [
            'data' => $data,
        ]);
    }
}
