<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create', function (): int {
    $email = $this->ask('Administrator email');
    $password = $this->secret('Administrator password (at least 12 characters)');

    $validator = Validator::make(
        ['email' => $email, 'password' => $password],
        [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'max:72'],
        ],
    );

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }

    User::create([
        'name' => 'Administrator',
        'email' => $email,
        'password' => $password,
    ]);

    $this->info('Administrator account created.');

    return 0;
})->purpose('Create an administrator account');
