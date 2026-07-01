@extends('layouts.auth')
@section('title', 'Reset Password — LinkedIn Clone')

@section('topbar_right')
    <a href="{{ url('/login') }}" class="btn-li btn-li-outline"
       style="width:auto;padding:7px 20px;font-size:14px;border-radius:24px;border:1.5px solid #0a66c2;">
        Sign in
    </a>
@endsection

@section('content')
<div class="auth-card">
    <div class="auth-card-body">

        <!-- Step A: Enter email -->
        <div id="fpStep1">
            <form action="{{ route('code.send') }}" method="post">
            <div style="width:56px;height:56px;border-radius:50%;background:#e8f0fb;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                <i class="bi bi-lock-fill" style="font-size:24px;color:#0a66c2;"></i>
            </div>

            <h1 style="font-size:24px;font-weight:700;margin-bottom:6px;">Forgot your password?</h1>
            <p style="font-size:14px;color:#666;margin-bottom:28px;">
                Enter your email and we'll send you a reset link.
            </p>

            <div class="li-input-wrap">
                <input type="email" class="li-input" id="fpEmail"  name="email" placeholder=" ">
                <label class="li-input-label" for="fpEmail">Email address</label>
            </div>
            <div id="fpEmailError" class="field-error" style="display:none;">
                <i class="bi bi-exclamation-circle-fill" style="font-size:12px;"></i> Please enter a valid email.
            </div>

            <button type="submit" class="btn-li btn-li-primary" onclick="submitForgot()" style="margin-top:8px;">
                Send reset link
            </button>
</form>
            <div style="text-align:center;margin-top:20px;">
                <a href="{{ url('/login') }}" class="auth-link" style="font-size:14px;">
                    <i class="bi bi-arrow-left"></i> Back to Sign in
                </a>
            </div>

        </div>

        <!-- Step B: Email sent -->
        <div id="fpStep2" style="display:none;text-align:center;">
            <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#e8f0fb,#cce0f5);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="bi bi-envelope-check-fill" style="font-size:30px;color:#0a66c2;"></i>
            </div>

            <h2 style="font-size:22px;font-weight:700;margin-bottom:8px;">Check your inbox</h2>
            <p style="font-size:14px;color:#666;margin-bottom:4px;">We sent a password reset link to</p>
            <p style="font-size:15px;font-weight:700;color:#191919;margin-bottom:24px;" id="fpEmailShow"></p>

            <div style="background:#f3f2ef;border:1px solid #e0dfdc;border-radius:8px;padding:16px;margin-bottom:24px;text-align:left;">
                <div style="font-size:13px;color:#666;line-height:1.7;">
                    <div><i class="bi bi-1-circle-fill text-li-blue me-2"></i>Open the email from LinkedIn Clone</div>
                    <div><i class="bi bi-2-circle-fill text-li-blue me-2"></i>Click the "Reset Password" button</div>
                    <div><i class="bi bi-3-circle-fill text-li-blue me-2"></i>Choose your new password</div>
                </div>
            </div>

            <button class="btn-li btn-li-outline" onclick="resendReset()" id="fpResendBtn" style="margin-bottom:16px;">
                Resend email
            </button>

            <div style="font-size:13px;color:#666;">
                Wrong email?
                <button onclick="document.getElementById('fpStep1').style.display='block';document.getElementById('fpStep2').style.display='none';"
                    style="background:none;border:none;color:#0a66c2;font-weight:600;cursor:pointer;font-size:13px;padding:0;">
                    Try again
                </button>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
function submitForgot() {
    const email = document.getElementById('fpEmail').value.trim();
    const re    = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!re.test(email)) {
        document.getElementById('fpEmailError').style.display = 'flex';
        document.getElementById('fpEmail').classList.add('is-invalid');
        return;
    }

    document.getElementById('fpEmailError').style.display = 'none';
    document.getElementById('fpEmailShow').textContent = email;
    document.getElementById('fpStep1').style.display = 'none';
    document.getElementById('fpStep2').style.display  = 'block';
}

function resendReset() {
    const btn = document.getElementById('fpResendBtn');
    btn.textContent = 'Sent!';
    btn.disabled = true;
    btn.style.background = '#f0faf4';
    btn.style.borderColor = '#057642';
    btn.style.color = '#057642';
    setTimeout(() => {
        btn.textContent = 'Resend email';
        btn.disabled = false;
        btn.style.background = '';
        btn.style.borderColor = '';
        btn.style.color = '';
    }, 4000);
}
</script>
@endsection
