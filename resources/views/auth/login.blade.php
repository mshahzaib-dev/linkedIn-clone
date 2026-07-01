@extends('layouts.auth')
@section('title', 'Sign In — LinkedIn Clone')

@section('topbar_right')
<span style="color:#666;">New to LinkedIn Clone?</span>
<a href="{{ url('/register') }}" class="btn-li btn-li-outline"
    style="width:auto;padding:7px 20px;font-size:14px;border-radius:24px;border:1.5px solid #0a66c2;">
    Join now
</a>
@endsection

@section('content')
<div class="auth-card">
    <div class="auth-card-body">

        <h1 style="font-size:28px;font-weight:700;margin-bottom:6px;color:#191919;">Sign in</h1>
        <p style="font-size:15px;color:#666;margin-bottom:28px;">Stay updated on your professional world</p>

        <!-- Google -->
        <a class="btn-li btn-google mb-3" type="button" href="{{ route('google.login') }}">
            <svg width="20" height="20" viewBox="0 0 48 48">
                <path fill="#EA4335"
                    d="M24 9.5c3.1 0 5.8 1.1 8 2.9l6-6C34.2 3.2 29.4 1 24 1 14.7 1 6.8 6.6 3.2 14.5l7 5.4C12 13.9 17.5 9.5 24 9.5z" />
                <path fill="#4285F4"
                    d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v8.5h12.7c-.6 3-2.3 5.5-4.8 7.2l7.3 5.7c4.3-4 6.3-9.8 6.3-16.9z" />
                <path fill="#FBBC05"
                    d="M10.2 28.6A14.4 14.4 0 0 1 9.5 24c0-1.6.3-3.2.7-4.6l-7-5.4A23.9 23.9 0 0 0 0 24c0 3.9.9 7.5 2.5 10.7l7.7-6.1z" />
                <path fill="#34A853"
                    d="M24 47c5.4 0 9.9-1.8 13.2-4.8l-7.3-5.7c-1.8 1.2-4.1 1.9-5.9 1.9-6.5 0-12-4.4-14-10.3l-7.7 6.1C6.8 41.4 14.7 47 24 47z" />
            </svg>
            Continue with Google
        </a>



        <div class="auth-or">or</div>

        <form action="{{ url('/login') }}" method="POST" id="loginForm">
            @csrf

            @if(session('error'))
            <div
                style="background:#fff0f0;border:1px solid #f5c6c6;border-radius:4px;padding:10px 14px;font-size:13px;color:#cc1016;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
            @endif

            <!-- Email -->
            <div class="li-input-wrap">
                <input type="text" class="li-input {{ $errors->has('email') ? 'is-invalid' : '' }}" id="loginEmail"
                    name="email" placeholder=" " value="{{ old('email') }}" autocomplete="email" autofocus>
                <label class="li-input-label" for="loginEmail">Email or phone</label>
            </div>
            @error('email')
            <div class="field-error"><i class="bi bi-exclamation-circle-fill" style="font-size:12px;"></i> {{ $message
                }}</div>
            @enderror

            <!-- Password -->
            <div class="li-input-wrap">
                <input type="password" class="li-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    id="loginPassword" name="password" placeholder=" " autocomplete="current-password"
                    style="padding-right:48px;">
                <label class="li-input-label" for="loginPassword">Password</label>
                <button type="button" class="li-input-icon" onclick="togglePwd('loginPassword','eyeLogin')">
                    <i class="bi bi-eye-slash" id="eyeLogin"></i>
                </button>
            </div>
            @error('password')
            <div class="field-error"><i class="bi bi-exclamation-circle-fill" style="font-size:12px;"></i> {{ $message
                }}</div>
            @enderror

            <div style="text-align:left;margin-bottom:20px;margin-top:-4px;">
                <input type="checkbox" name="remember" id="remember" value="1">

                <label for="remember">
                    remember me
                </label>
                <!-- <a href="{{ route('password.request') }}" class="auth-link" style="font-size:14px;">Forgot password?</a> -->
            </div>
            <div style="text-align:right;margin-bottom:20px;margin-top:-4px;">
                <a href="{{ route('password.request') }}" class="auth-link" style="font-size:14px;">Forgot password?</a>
            </div>

            <button type="submit" class="btn-li btn-li-primary">Sign in</button>
        </form>

    </div>

    <div style="text-align:center;font-size:14px;color:#666;padding:16px;border-top:1px solid #f3f2ef;">
        New to LinkedIn Clone?
        <a href="{{ url('/register') }}" class="auth-link ms-1">Join now</a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePwd(inputId, iconId) {
        const i = document.getElementById(inputId);
        const e = document.getElementById(iconId);
        i.type = i.type === 'password' ? 'text' : 'password';
        e.className = i.type === 'password' ? 'bi bi-eye-slash' : 'bi bi-eye';
    }
</script>
@endsection