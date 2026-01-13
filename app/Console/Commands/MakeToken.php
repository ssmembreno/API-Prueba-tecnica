<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeToken extends Command
{
    protected $signature = 'user:token {email}';
    protected $description = 'Create a Sanctum token for a user by email';

    public function handle(): int
    {
        $email = $this->argument('email');

        $user = User::where('email', $email)->first();
        if (!$user) {
            $this->error("User not found: {$email}");
            return self::FAILURE;
        }

        $token = $user->createToken('postman')->plainTextToken;

        $this->info($token);

        return self::SUCCESS;
    }
}

