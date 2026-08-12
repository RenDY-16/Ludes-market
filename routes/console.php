<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-bumdes', function () {
    $this->info('BUMDes Berkah - Laravel edition');
})->purpose('Menampilkan identitas aplikasi');
