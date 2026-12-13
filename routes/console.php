<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| SIMASHTER - Academic Period Scheduler
|--------------------------------------------------------------------------
| Sinkronisasi periode akademik berdasarkan kalender Hijriah Umm al-Qura.
| Berjalan setiap hari pukul 00:05 WIB.
*/

Schedule::command('academic-period:sync')
    ->dailyAt('00:05')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();
