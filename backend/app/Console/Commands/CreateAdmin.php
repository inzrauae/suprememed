<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'supra:admin {email} {--name=Administrator}';

    protected $description = 'Create an administrator, or reset the password of an existing user';

    public function handle(): int
    {
        $data = ['email' => $this->argument('email'), 'password' => (string) $this->secret('Password (at least 10 characters)')];
        $check = Validator::make($data, ['email' => ['required', 'email'], 'password' => ['required', Password::defaults()]]);
        if ($check->fails()) {
            $this->error($check->errors()->first());

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $data['email']]);
        $user->fill(['name' => $user->name ?: $this->option('name'), 'password' => $data['password'], 'role' => 'admin'])->save();
        $this->info('Administrator ready: '.$user->email);

        return self::SUCCESS;
    }
}
