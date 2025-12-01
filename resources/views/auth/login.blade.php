<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NotesGallery</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: "Inter", sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            position: relative;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(212, 175, 55, 0.12) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(212, 175, 55, 0.08) 0%, transparent 50%);
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .container {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Back button */
        .back-btn {
            position: absolute;
            top: 25px;
            left: 25px;
            background: rgba(212, 175, 55, 0.15);
            border: 2px solid rgba(212, 175, 55, 0.3);
            backdrop-filter: blur(10px);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #d4af37;
            text-decoration: none;
            transition: all 0.3s ease;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }

        .back-btn:hover {
            background: rgba(212, 175, 55, 0.25);
            border-color: rgba(212, 175, 55, 0.5);
            transform: translateX(-3px);
        }

        .back-btn svg {
            width: 18px;
            height: 18px;
            fill: #d4af37;
        }

        /* Login card */
        .login-card {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            padding: 45px 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Decorative corner */
        .login-card::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.15), transparent);
            border-radius: 50%;
        }

        /* Logo */
        .logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #d4af37, #f4d03f);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
            position: relative;
            z-index: 1;
        }

        .logo svg {
            width: 40px;
            height: 40px;
            fill: #1a1a1a;
        }

        h3 {
            text-align: center;
            font-weight: 700;
            font-size: 2rem;
            color: #d4af37;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);
            position: relative;
            z-index: 1;
        }

        .subtitle {
            text-align: center;
            color: #b0b0b0;
            margin-bottom: 35px;
            font-size: 0.95rem;
            position: relative;
            z-index: 1;
        }

        /* Alert */
        .alert {
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 10px;
            padding: 12px 15px;
            color: #d4af37;
            margin-bottom: 20px;
            font-size: 0.9rem;
            position: relative;
            z-index: 1;
        }

        /* Form styling */
        form {
            position: relative;
            z-index: 1;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: #d4af37;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .form-label svg {
            width: 18px;
            height: 18px;
            fill: #d4af37;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            border-radius: 12px;
            padding: 14px 18px;
            border: 2px solid rgba(212, 175, 55, 0.2);
            background: #1a1a1a;
            color: #e0e0e0;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-control::placeholder {
            color: #666;
        }

        .form-control:focus {
            background: #1a1a1a;
            border-color: rgba(212, 175, 55, 0.5);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
        }

        .error-message {
            color: #e03131;
            font-size: 0.85rem;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-primary {
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.05rem;
            border: none;
            background: linear-gradient(135deg, #d4af37, #f4d03f);
            color: #1a1a1a;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.6);
        }

        .btn-primary svg {
            width: 20px;
            height: 20px;
            fill: #1a1a1a;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #b0b0b0;
            font-size: 0.95rem;
        }

        .register-link a {
            color: #d4af37;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .register-link a:hover {
            color: #f4d03f;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-card {
                padding: 35px 25px;
            }

            h3 {
                font-size: 1.6rem;
            }

            .back-btn {
                top: 15px;
                left: 15px;
                padding: 8px 15px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>

<body>

    <a href="/" class="back-btn">
        <svg viewBox="0 0 24 24">
            <path d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z"/>
        </svg>
        Back to Home
    </a>

    <div class="container">
        <div class="login-card">
            <!-- Logo -->
            <div class="logo">
                <svg viewBox="0 0 24 24">
                    <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
                </svg>
            </div>

            <h3>Welcome Back</h3>
            <p class="subtitle">Sign in to access your notes and photos</p>

            {{-- Status --}}
            @if (session('status'))
                <div class="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <svg viewBox="0 0 24 24">
                            <path d="M20,8L12,13L4,8V6L12,11L20,6M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4Z"/>
                        </svg>
                        Email Address
                    </label>
                    <div class="input-wrapper">
                        <input id="email" 
                               class="form-control" 
                               type="email" 
                               name="email"
                               value="{{ old('email') }}" 
                               required 
                               autofocus 
                               placeholder="your.email@example.com">
                    </div>
                    @error('email')
                        <div class="error-message">⚠ {{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <svg viewBox="0 0 24 24">
                            <path d="M12,17A2,2 0 0,0 14,15C14,13.89 13.1,13 12,13A2,2 0 0,0 10,15A2,2 0 0,0 12,17M18,8A2,2 0 0,1 20,10V20A2,2 0 0,1 18,22H6A2,2 0 0,1 4,20V10C4,8.89 4.9,8 6,8H7V6A5,5 0 0,1 12,1A5,5 0 0,1 17,6V8H18M12,3A3,3 0 0,0 9,6V8H15V6A3,3 0 0,0 12,3Z"/>
                        </svg>
                        Password
                    </label>
                    <div class="input-wrapper">
                        <input id="password" 
                               class="form-control" 
                               type="password" 
                               name="password"
                               required 
                               placeholder="Enter your password">
                    </div>
                    @error('password')
                        <div class="error-message">⚠ {{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary">
                    <svg viewBox="0 0 24 24">
                        <path d="M10,17V14H3V10H10V7L15,12L10,17M10,2H19A2,2 0 0,1 21,4V20A2,2 0 0,1 19,22H10A2,2 0 0,1 8,20V18H10V20H19V4H10V6H8V4A2,2 0 0,1 10,2Z"/>
                    </svg>
                    Sign In
                </button>
            </form>

            <!-- Register Link -->
            <p class="register-link">
                Don't have an account?
                <a href="{{ route('register') }}">Create one now</a>
            </p>
        </div>
    </div>

</body>

</html>