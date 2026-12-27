<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('bassiprog:admin-account {--email=} {--reset : Reset an existing admin account password}')]
#[Description('Create or reset a BASSIPROG administrator account')]
class CreateAdminAccount extends Command
{
    public function handle(): int
    {
        $email = $this->option('email') ?: config('company.admin_email');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Provide a valid email with --email or set BASSIPROG_ADMIN_EMAIL.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user && (! $user->is_admin || ! $this->option('reset'))) {
            $this->error('An account already uses this email. Existing admin passwords are only replaced with --reset.');

            return self::FAILURE;
        }

        $temporaryPassword = bin2hex(random_bytes(24));
        $user ??= new User;
        $user->name = 'BASSIPROG Administrator';
        $user->email = $email;
        $user->password = $temporaryPassword;
        $user->is_admin = true;
        $user->save();

        $this->info($user->wasRecentlyCreated ? 'Administrator account created.' : 'Administrator password reset.');
        $this->line("Login email: {$email}");
        $this->line("Generated password (shown once): {$temporaryPassword}");
        $this->warn('Copy this generated password now. It is not stored in plain text and cannot be shown again.');

        return self::SUCCESS;
    }
}
