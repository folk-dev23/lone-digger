<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('lone-digger:about', function () {
    $this->info('Lone Digger ticketing platform is ready.');
});
