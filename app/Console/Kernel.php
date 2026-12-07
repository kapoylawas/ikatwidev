<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Penonaktifan anggota yang tidak membayar iuran 2024-2026: berlaku mulai 1 Januari 2027.
        // Hanya berjalan sekali pada tanggal tersebut (rentang tahun dikunci agar tidak ikut tahun 2027).
        $schedule->command('anggota:nonaktifkan-tunggakan --dari=2024 --sampai=2026 --eksekusi --tanpa-konfirmasi')
            ->dailyAt('00:05')
            ->when(fn () => now('Asia/Jakarta')->format('Y-m-d') === '2027-01-01')
            ->appendOutputTo(storage_path('logs/nonaktifkan-tunggakan.log'));
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
