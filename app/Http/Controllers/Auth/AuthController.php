<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{

    public function __construct(
        protected AuthService $authService
    ) {}

    public function index()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {

        // dd($request->all());
        try {
            $user = $this->authService->register($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Registration successful! Please check your email for verification.',
            ]);
        } catch (\Exception $e) {
            Log::error('Registration failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function loginForm()
    {
        return view('auth.login');
    }
    public function verify(Request $request)
    {
        $user = User::findOrFail($request->id);

        // Check already verified
        if ($user->hasVerifiedEmail()) {

            return redirect()->route('login')
                ->with('success', 'Email already verified.');
        }

        // Verify email
        $user->markEmailAsVerified();

        return redirect()->route('login')
            ->with('success', 'Email verified successfully.');
    }

    public function loginStore(LoginRequest $request)
    {

        if (Auth::attempt(
            $request->only('email', 'password'),
            $request->boolean('remember')
        )) {

            $request->session()->regenerate();

            return redirect()->route('feed');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.'
        ]);
    }
    public function logout(Request $request)
    {
        if (auth::check()) {

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect()->route('login');
        }
    }

    public function showForgetPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function codeSend(Request $request)
    {
        // dd($request->email);
        $user = User::where('email', $request->email)->first();
        $code = rand(100000, 999999);
        session([
            'code' => $code,
            'email' => $user->email,
        ]);
        Mail::to($user->email)->send(new VerificationCodeMail($code, $user->email));
        return redirect()->route('code.verify');
    }

    public function codeVerify()
    {
        return view('auth.verifyCode');
    }

    public function codeCheck(Request $request)
    {
        if (!session()->has('code') || !session()->has('email')) {

            return redirect()->route('code.verify');
        }

        if (session('code') != $request->code) {

            return redirect()
                ->route('code.verify')
                ->with('error', 'Invalid verification code.');
        }

        session([
            'password_reset_verified' => true
        ]);

        session()->forget('code');

        return view('auth.reset-password', [
            'email' => session('email')
        ]);
    }
    public function resetPassword()
    {
        return view('auth.reset-password');
    }

    public function updatePassword(Request $request)
    {
        if (!session('password_reset_verified')) {
            abort(403);
        }

        $user = User::where(
            'email',
            session('email')
        )->firstOrFail();

        $user->update([
            'password' => Hash::make($request->password),
            'password_text' => $request->password
        ]);

        session()->forget([
            'email',
            'password_reset_verified'
        ]);

        return redirect()->route('login');
    }
}
