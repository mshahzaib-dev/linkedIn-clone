<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Reset Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-md-5">

            <div class="card shadow border-0">
                <div class="card-body p-4">

                    <h3 class="fw-bold mb-2">
                        Reset Password
                    </h3>

                    <p class="text-muted mb-4">
                        Enter your new password below.
                    </p>

                    <form action="{{ route('update-password') }}" method="POST">

                        @csrf

                        <input
                            type="hidden"
                            name="token"
                            value=""
                        >

                        <input
                            type="hidden"
                            name="email"
                            value="{{ request()->email }}"
                        >

                        <div class="mb-3">
                            <label class="form-label">
                                New Password
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                required
                            >

                            @error('password')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                name="password_confirmation"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Reset Password
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}">
                            Back to Login
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>