<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Define a custom Artisan command named 'inspire'
Artisan::command('inspire', function () {
    // Display an inspiring quote when the command is executed
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote'); // Describe the purpose of the command
