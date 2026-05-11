<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:make-admin {email : User email} {--revoke : Remove admin role instead of granting it}', function () {
    $email = (string) $this->argument('email');
    $revoke = (bool) $this->option('revoke');

    $user = User::query()->where('email', $email)->first();

    if (!$user) {
        $this->error("User not found: {$email}");
        return;
    }

    $user->is_admin = !$revoke;
    $user->save();

    if ($revoke) {
        $this->info("Admin role revoked for {$email}");
        return;
    }

    $this->info("Admin role granted to {$email}");
})->purpose('Grant or revoke admin role by email');
