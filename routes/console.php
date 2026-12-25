<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

#create (or reset) an admin account: php artisan make:admin
Artisan::command('make:admin', function () {
    $name = $this->ask('Admin name');
    $email = $this->ask('Admin email');
    $password = $this->secret('Password (at least 8 characters)');

    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 8) {
        $this->error('Enter a valid email and a password of at least 8 characters.');
        return 1;
    }

    \App\Models\User::updateOrCreate(
        ['email' => $email],
        ['name' => $name, 'password' => $password, 'role' => 'admin', 'panel' => null]
    );

    $this->info("Admin {$email} is ready. Sign in at /login");
})->purpose('Create an admin account, or reset its password');
