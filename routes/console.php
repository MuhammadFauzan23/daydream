<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('daydream:about', function () {
    $this->comment('Daydream UMKM Accounting System');
})->purpose('Display Daydream application info');
