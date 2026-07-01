<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class SocialController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->redirect();
    }
    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();


        $user = User::where(
            'email',
            $googleUser->email
        )->first();

        if (!$user) {

            $user = User::create([

                'name' => $googleUser->name,

                'username' =>
                Str::slug($googleUser->name)
                    . rand(100, 999),

                'email' => $googleUser->email,

                'provider' => 'google',

                'provider_id' => $googleUser->id,

                'email_verified_at' => now(),

            ]);
        }
        // dd($user);

        Auth::login($user);

        return redirect()->route('feed');
    }
}
