<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthService
{

    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $fullName = $data['name'];
            if (!empty($data['last_name'])) {
                $fullName .= ' ' . $data['last_name'];
            }

            $username = $data['username'] ?? Str::slug($data['name'], '') . rand(1, 999);

            $user = User::create([
                'name'          => $fullName,
                'username'      => $username,
                'email'         => $data['email'],
                'password'      => $data['password'],      
                'password_text' => $data['password'],       
            ]);

            Log::info('User registered', ['user_id' => $user->id, 'email' => $user->email]);

             $user->sendEmailVerificationNotification();

            return $user;
        });
    }
}
