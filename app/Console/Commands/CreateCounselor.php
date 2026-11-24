<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('nexa:guru-baru {--name= : Nama guru BK} {--email= : Email untuk masuk}')]
#[Description('Membuat akun guru BK (guru BK tidak bisa mendaftar sendiri lewat web)')]
class CreateCounselor extends Command
{
    /**
     * Create a guru BK account. The password is always asked, never passed as an option, so it
     * does not end up in the shell history.
     */
    public function handle(): int
    {
        $data = [
            'name' => $this->option('name') ?: $this->ask('Nama guru BK'),
            'email' => $this->option('email') ?: $this->ask('Email'),
            'password' => $this->secret('Kata sandi (minimal 8 karakter)'),
        ];
        $data['password_confirmation'] = $this->secret('Ulangi kata sandi');

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->components->error($message);
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_COUNSELOR,
        ]);

        $this->components->info("Akun guru BK {$data['name']} ({$data['email']}) berhasil dibuat.");

        return self::SUCCESS;
    }
}
