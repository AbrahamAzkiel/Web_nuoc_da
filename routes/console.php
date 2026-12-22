<?php

use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:grant {email}', function (string $email): int {
    $user = User::query()->where('email', $email)->first();

    if (! $user) {
        $this->error('No user exists with that email address.');

        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info("Admin access granted to {$user->email}.");

    return 0;
})->purpose('Grant Filament admin access to an existing user');

Artisan::command('admin:revoke {email}', function (string $email): int {
    $user = User::query()->where('email', $email)->first();

    if (! $user) {
        $this->error('No user exists with that email address.');

        return 1;
    }

    $user->forceFill(['is_admin' => false])->save();
    $this->info("Admin access revoked for {$user->email}.");

    return 0;
})->purpose('Revoke Filament admin access from a user');

// Run before each deploy: fills a new database with the starting content, and
// never overwrites a database that already has a company profile.
Artisan::command('app:seed-if-empty', function () {
    if (CompanyProfile::query()->exists()) {
        return 0;
    }

    return $this->call('db:seed', ['--force' => true]);
})->purpose('Seed the database only when it is empty');
