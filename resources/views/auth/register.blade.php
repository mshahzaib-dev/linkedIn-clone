@extends('layouts.auth')
@section('title', 'Join LinkedIn Clone')

@section('topbar_right')
<span style="color:#666;">Already on LinkedIn Clone?</span>
<a href="{{ url('/login') }}" class="btn-li btn-li-outline"
    style="width:auto;padding:7px 20px;font-size:14px;border-radius:24px;border:1.5px solid #0a66c2;">
    Sign in
</a>
@endsection

@section('styles')
<style>
    /* Transition between steps */
    .reg-step {
        display: none;
        animation: fadeIn .25s ease;
    }

    .reg-step.active {
        display: block;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(8px)
        }

        to {
            opacity: 1;
            transform: translateY(0)
        }
    }

    /* Username suggestions */
    .username-pill {
        display: inline-block;
        background: #f3f2ef;
        border: 1.5px solid #e0dfdc;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        margin: 4px;
        transition: all .15s;
        color: #191919;
    }

    .username-pill:hover {
        background: #e8f0fb;
        border-color: #0a66c2;
        color: #0a66c2;
    }
</style>
@endsection

@section('content')
<div class="auth-card">

    <!-- Step indicator -->
    <div class="step-bar" id="stepBar">
        <div class="step-item">
            <div class="step-circle active" id="sc1">1</div>
            <span class="step-label active" id="sl1">Account</span>
        </div>
        <div class="step-line" id="line1"></div>
        <div class="step-item">
            <div class="step-circle" id="sc2">2</div>
            <span class="step-label" id="sl2">Verify Email</span>
        </div>
    </div>

    <div class="auth-card-body">

        <!-- ══════════ STEP 1: Account Details ══════════ -->
        <div class="reg-step active" id="step1">
            <form action="" id="personalInfoForm">
                <h2 style="font-size:22px;font-weight:700;margin-bottom:4px;">Create your account</h2>
                <p style="font-size:14px;color:#666;margin-bottom:24px;">Make the most of your professional life</p>

                <!-- Google -->
                <button class="btn-li btn-google mb-3" type="button">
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
                </button>

                <div class="auth-or">or</div>

                <!-- Name row -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                    <div class="li-input-wrap" style="margin-bottom:0;">
                        <input type="text" class="li-input" id="firstName" name="name" placeholder=" ">
                        <label class="li-input-label" for="firstName">First name</label>
                    </div>
                    <div class="li-input-wrap" style="margin-bottom:0;">
                        <input type="text" class="li-input" id="lastName" name="last_name" placeholder=" ">
                        <label class="li-input-label" for="lastName">Last name</label>
                    </div>
                </div>
                <div id="nameError" class="field-error" style="display:none;margin-top:-8px;margin-bottom:12px;">
                    <i class="bi bi-exclamation-circle-fill" style="font-size:12px;"></i> Please enter your first and
                    last name.
                </div>

                <!-- Email -->
                <div class="li-input-wrap">
                    <input type="email" class="li-input" id="regEmail" placeholder=" " name="email">
                    <label class="li-input-label" for="regEmail">Email address</label>
                </div>
                <div id="emailError" class="field-error" style="display:none;">
                    <i class="bi bi-exclamation-circle-fill" style="font-size:12px;"></i>
                    <span id="emailErrorText">Please enter a valid email.</span>
                </div>

                <!-- Password -->
                <div class="li-input-wrap">
                    <input type="password" class="li-input" id="regPassword" name="password" placeholder=" "
                        oninput="checkPwdStrength(this.value)" style="padding-right:48px;">
                    <label class="li-input-label" for="regPassword">Password</label>
                    <button type="button" class="li-input-icon" onclick="togglePwd('regPassword','eyeReg')">
                        <i class="bi bi-eye-slash" id="eyeReg"></i>
                    </button>
                </div>
                <div class="pwd-strength" id="pwdBars">
                    <div class="pwd-bar" id="bar1"></div>
                    <div class="pwd-bar" id="bar2"></div>
                    <div class="pwd-bar" id="bar3"></div>
                    <div class="pwd-bar" id="bar4"></div>
                </div>
                <div id="pwdHint" style="font-size:12px;color:#666;margin-bottom:16px;">Use 8+ characters with letters,
                    numbers &amp; symbols.</div>
                <div id="pwdError" class="field-error" style="display:none;">
                    <i class="bi bi-exclamation-circle-fill" style="font-size:12px;"></i> Password must be at least 8
                    characters.
                </div>

                <!-- Confirm Password -->
                <div class="li-input-wrap">
                    <input type="password" class="li-input" id="regConfirmPassword" name="password_confirmation"
                        placeholder=" " oninput="checkConfirmPwd()" style="padding-right:48px;">
                    <label class="li-input-label" for="regConfirmPassword">Confirm password</label>
                    <button type="button" class="li-input-icon" onclick="togglePwd('regConfirmPassword','eyeConfirm')">
                        <i class="bi bi-eye-slash" id="eyeConfirm"></i>
                    </button>
                </div>
                <div id="confirmPwdError" class="field-error" style="display:none;">
                    <i class="bi bi-exclamation-circle-fill" style="font-size:12px;"></i> Passwords do not match.
                </div>

                <p style="font-size:12px;color:#666;line-height:1.6;margin-bottom:20px;">
                    By clicking Agree &amp; Continue, you agree to the
                    <a href="#" class="auth-link" style="font-size:12px;">User Agreement</a>,
                    <a href="#" class="auth-link" style="font-size:12px;">Privacy Policy</a>, and
                    <a href="#" class="auth-link" style="font-size:12px;">Cookie Policy</a>.
                </p>

                <button type="submit" id="submit" class="btn-li btn-li-primary" ">Agree &amp; Continue</button>


                <p style=" text-align:center;font-size:14px;color:#666;margin-top:20px;margin-bottom:0;">
                    Already a member? <a href="{{ url('/login') }}" class="auth-link">Sign in</a>
                    </p>
            </form>
        </div>

        <!-- ══════════ STEP 2: Email Verification ══════════ -->
        <div class="reg-step" id="step2">

            <div style="text-align:center;">
                <div class="verify-icon-wrap">
                    <svg width="36" height="36" viewBox="0 0 48 48" fill="none">
                        <rect width="48" height="48" rx="24" fill="#e8f0fb" />
                        <path d="M10 16a2 2 0 012-2h24a2 2 0 012 2v16a2 2 0 01-2 2H12a2 2 0 01-2-2V16z" stroke="#0a66c2"
                            stroke-width="2.5" fill="none" />
                        <path d="M10 18l14 10 14-10" stroke="#0a66c2" stroke-width="2.5" stroke-linecap="round"
                            fill="none" />
                    </svg>
                </div>

                <h2 style="font-size:22px;font-weight:700;margin-bottom:8px;">Check your email</h2>
                <p style="font-size:14px;color:#666;margin-bottom:4px;">We sent a verification link to</p>
                <p style="font-size:15px;font-weight:700;color:#191919;margin-bottom:8px;" id="emailDisplay">
                    your@email.com</p>
            </div>

            <!-- Email badge -->
            <div class="verify-email-badge">
                <div
                    style="width:40px;height:40px;border-radius:8px;background:#0a66c2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-envelope-fill" style="color:#fff;font-size:18px;"></i>
                </div>
                <div>
                    <div style="font-size:13px;font-weight:700;color:#191919;">Email Verification</div>
                    <div style="font-size:12px;color:#666;">Click the link sent to your inbox to verify your account
                    </div>
                </div>
            </div>

            <!-- Info message -->
            <div style="background:#f3f2ef;border-radius:10px;padding:16px;margin:16px 0;text-align:center;">
                <i class="bi bi-info-circle-fill"
                    style="color:#0a66c2;font-size:18px;display:block;margin-bottom:8px;"></i>
                <p style="font-size:13px;color:#444;margin:0;line-height:1.6;">
                    A verification link has been sent to your email address.<br>
                    Please open your inbox and click the link to activate your account.
                </p>
            </div>

            <!-- Resend -->
            <div style="text-align:center;font-size:14px;color:#666;margin-bottom:12px;">
                Didn't receive the email?
                <button class="resend-btn" id="resendBtn" onclick="resendEmail()" disabled>
                    Resend (<span id="resendTimer">30</span>s)
                </button>
            </div>

            <div style="text-align:center;margin-top:4px;">
                <button type="button" onclick="goStep(1)"
                    style="background:none;border:none;color:#666;font-size:13px;cursor:pointer;text-decoration:underline;">
                    Wrong email? Go back
                </button>
            </div>
        </div>

        <!-- ══════════ STEP 3: Success ══════════ -->
        <div class="reg-step" id="step3" style="text-align:center;padding:16px 0;">
            <div
                style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#d4edda,#a8e6b5);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="bi bi-check-lg" style="font-size:36px;color:#057642;"></i>
            </div>
            <h2 style="font-size:22px;font-weight:700;margin-bottom:8px;">Welcome aboard! 🎉</h2>
            <p style="font-size:14px;color:#666;margin-bottom:24px;">
                Your account has been created successfully.<br>
                Let's build your professional profile.
            </p>
            <a href="{{ url('/feed') }}" class="btn-li btn-li-primary" style="text-decoration:none;display:flex;">
                Go to LinkedIn Clone
            </a>
        </div>

    </div><!-- /auth-card-body -->
</div><!-- /auth-card -->
@endsection

@section('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
    /* ═══════════════════════════════════
       STEP NAVIGATION
    ═══════════════════════════════════ */
    function goStep(n) {
        document.querySelectorAll('.reg-step').forEach(s => s.classList.remove('active'));
        document.getElementById('step' + n).classList.add('active');
        updateStepBar(n);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    // RegisterStore
    document.addEventListener("DOMContentLoaded", function () {

        document.getElementById('personalInfoForm').addEventListener('submit', function (e) {

            e.preventDefault();

            // ── Client-side validation ──
            let valid = true;

            const fn = document.getElementById('firstName').value.trim();
            const ln = document.getElementById('lastName').value.trim();
            if (!fn || !ln) {
                document.getElementById('nameError').style.display = 'flex';
                document.getElementById('firstName').classList.add('is-invalid');
                document.getElementById('lastName').classList.add('is-invalid');
                valid = false;
            } else {
                document.getElementById('nameError').style.display = 'none';
                document.getElementById('firstName').classList.remove('is-invalid');
                document.getElementById('lastName').classList.remove('is-invalid');
            }

            const email = document.getElementById('regEmail').value.trim();
            const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRe.test(email)) {
                document.getElementById('emailError').style.display = 'flex';
                document.getElementById('emailErrorText').textContent = 'Please enter a valid email address.';
                document.getElementById('regEmail').classList.add('is-invalid');
                valid = false;
            } else {
                document.getElementById('emailError').style.display = 'none';
                document.getElementById('regEmail').classList.remove('is-invalid');
            }

            const pwd = document.getElementById('regPassword').value;
            if (pwd.length < 8) {
                document.getElementById('pwdError').style.display = 'flex';
                document.getElementById('regPassword').classList.add('is-invalid');
                valid = false;
            } else {
                document.getElementById('pwdError').style.display = 'none';
                document.getElementById('regPassword').classList.remove('is-invalid');
            }

            const confirmPwd = document.getElementById('regConfirmPassword').value;
            if (pwd !== confirmPwd) {
                document.getElementById('confirmPwdError').style.display = 'flex';
                document.getElementById('regConfirmPassword').classList.add('is-invalid');
                valid = false;
            } else {
                document.getElementById('confirmPwdError').style.display = 'none';
                document.getElementById('regConfirmPassword').classList.remove('is-invalid');
            }

            if (!valid) return;

            // Auto-generate username from first + last name
            const username = (fn + ln).toLowerCase().replace(/[^a-z0-9]/g, '') + Math.floor(Math.random() * 999 + 1);

            const data = {
                name: fn,
                last_name: ln,
                username: username,
                email: email,
                password: pwd,
                password_confirmation: confirmPwd
            };

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch("{{ route('register.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            })
            .then(res => {
                if (!res.ok) {
                    return res.json().catch(() => ({ message: 'Server error (' + res.status + ')' }));
                }
                return res.json();
            })
            .then(result => {
                console.log(result);
                if (result.success) {
                    const email2 = document.getElementById('regEmail').value;
                    document.getElementById('emailDisplay').textContent = email2;
                    goStep(2);
                    startResendTimer();
                } else {
                    // Show server error
                    const msg = result.message || 'Registration failed. Please try again.';
                    if (result.errors) {
                        // Laravel validation errors
                        const firstError = Object.values(result.errors)[0][0];
                        alert(firstError);
                    } else {
                        alert(msg);
                    }
                }
            })
            .catch(err => {
                console.error('Registration error:', err);
            });

        });

    });

    function updateStepBar(n) {
        for (let i = 1; i <= 2; i++) {
            const sc = document.getElementById('sc' + i);
            const sl = document.getElementById('sl' + i);
            sc.className = 'step-circle';
            sl.className = 'step-label';
            if (i < n) { sc.classList.add('done'); sl.classList.add('done'); sc.innerHTML = '<i class="bi bi-check-lg" style="font-size:13px;"></i>'; }
            else if (i === n) { sc.classList.add('active'); sl.classList.add('active'); if (!sc.textContent.includes('✓')) sc.textContent = i; }
            else { sc.textContent = i; }
        }
        const line = document.getElementById('line1');
        if (line) line.className = 'step-line' + (1 < n ? ' done' : '');
    }

    /* ═══════════════════════════════════
       CONFIRM PASSWORD CHECK
    ═══════════════════════════════════ */
    function checkConfirmPwd() {
        const pwd = document.getElementById('regPassword').value;
        const confirm = document.getElementById('regConfirmPassword').value;
        const err = document.getElementById('confirmPwdError');
        if (confirm && pwd !== confirm) {
            err.style.display = 'flex';
            document.getElementById('regConfirmPassword').classList.add('is-invalid');
        } else {
            err.style.display = 'none';
            document.getElementById('regConfirmPassword').classList.remove('is-invalid');
        }
    }

    /* ═══════════════════════════════════
       PASSWORD STRENGTH
    ═══════════════════════════════════ */
    function checkPwdStrength(val) {
        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const colors = ['#cc1016', '#e7a933', '#0a66c2', '#057642'];
        const labels = ['Weak', 'Fair', 'Good', 'Strong'];
        const bars = ['bar1', 'bar2', 'bar3', 'bar4'];

        bars.forEach((id, i) => {
            const bar = document.getElementById(id);
            bar.style.background = i < score ? colors[score - 1] : '#e0dfdc';
        });

        if (val.length > 0) {
            document.getElementById('pwdHint').textContent = labels[score - 1] || 'Too short';
            document.getElementById('pwdHint').style.color = score >= 3 ? '#057642' : (score === 2 ? '#e7a933' : '#cc1016');
        } else {
            document.getElementById('pwdHint').textContent = 'Use 8+ characters with letters, numbers & symbols.';
            document.getElementById('pwdHint').style.color = '#666';
        }
    }

    /* ═══════════════════════════════════
       STEP 2: EMAIL VERIFICATION
    ═══════════════════════════════════ */

    /* Resend timer */
    let timerInterval;
    function startResendTimer() {
        let secs = 30;
        const btn = document.getElementById('resendBtn');
        const timer = document.getElementById('resendTimer');
        btn.disabled = true;
        clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            secs--;
            timer.textContent = secs;
            if (secs <= 0) {
                clearInterval(timerInterval);
                btn.disabled = false;
                btn.innerHTML = 'Resend link';
            }
        }, 1000);
    }

    function resendEmail() {
        const btn = document.getElementById('resendBtn');
        btn.innerHTML = 'Resend (<span id="resendTimer">30</span>s)';
        startResendTimer();
        // Show toast-like feedback
        const el = document.createElement('div');
        el.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#191919;color:#fff;padding:10px 20px;border-radius:6px;font-size:13px;font-weight:600;z-index:9999;';
        el.textContent = '✅ Verification link resent!';
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 3000);
    }
</script>
@endsection