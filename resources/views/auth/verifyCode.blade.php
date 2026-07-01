<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Email</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">

        <div class="col-md-5">

            <div class="card shadow border-0">
                <div class="card-body p-4">

                    <h3 class="fw-bold mb-2">
                        Verify Your Email
                    </h3>

                    <p class="text-muted mb-4">
                        Enter the 6-digit code sent to your email address.
                    </p>

                    <form action="{{ route('code.Check') }}" method="post">

                        <input
                            type="hidden"
                            id="email"
                            value=""
                        >

                        <div class="mb-3">
                            <label class="form-label">
                                Verification Code
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="verificationCode"
                            name="code"
                                placeholder="Enter code"
                            >
                        </div>

                        <div
                            id="errorMessage"
                            class="alert alert-danger d-none"
                        ></div>

                        <div
                            id="successMessage"
                            class="alert alert-success d-none"
                        ></div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Verify Email
                        </button>

                    </form>

                    <button
                        type="button"
                        class="btn btn-link mt-3 p-0"
                        onclick""
                    >
                        Resend Code
                    </button>

                </div>
            </div>

        </div>

    </div>
</div>


</body>
</html>