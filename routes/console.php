<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('optimize:production', function () {
    $this->info('Memulai optimasi untuk Production...');
    $this->call('config:cache');
    $this->call('route:cache');
    $this->call('view:cache');
    $this->call('event:cache');
    $this->info('Selesai! Aplikasi siap menerima ribuan request.');
})->purpose('Cache semua konfigurasi dan rute untuk kecepatan maksimum di production');
