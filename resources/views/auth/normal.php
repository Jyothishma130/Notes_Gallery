<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: "Inter", sans-serif;
        }

        body {
            background: url('/images/Index-bg.jpg') center/cover no-repeat;
            position: relative;
        }

        body::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(2px);
        }

        .container {
            position: relative;
            z-index: 2;
        }

        .full-height-center {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(14px);
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            padding: 40px 30px;
            width: 100%;
            box-shadow: 0 8px 35px rgba(0, 0, 0, 0.3);
        }

        h3 {
            text-align: center;
            font-weight: 700;
            color: #fff;
            margin-bottom: 25px;
        }

        .form-label {
            color: #f0f0f0;
            font-weight: 600;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 14px;
            background: rgba(255, 255, 255, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
        }

        .form-control::placeholder {
            color: #e8e8e8;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.35);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.25);
        }

        .btn-primary {
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
        }

        .back-btn {
            position: absolute;
            top: 25px;
            left: 25px;
            background: rgba(255, 255, 255, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(6px);
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 0.9rem;
            color: #fff;
            text-decoration: none;
            transition: 0.2s ease;
            z-index: 3;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        p a {
            color: #fff;
            font-weight: 600;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <a href="/" class="back-btn">← Back to HOME</a>
    <div class="container full-height-center">
        <div class="col-md-6">
            <div class="glass-card">

                <h3>Register</h3>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                        @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mt-3">
                        <x-input-label for="form-label" :value="__('Confirm Password')" />

                        <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                            name="password_confirmation" required autocomplete="new-password" />

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>

                <p class="mt-3 text-center text-white">
                    Already have an account?
                    <a href="{{ route('login') }}" style="color:#5ad7ff; font-weight:600;">Login</a>
                </p>

            </div>
        </div>
    </div>

</body>

</html>