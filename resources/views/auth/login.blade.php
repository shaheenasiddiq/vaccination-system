<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | VacciTrack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #16a085;
            --primary-dark: #0f766e;
            --secondary: #ff7a59;
            --cream: #fff8ef;
            --mint: #e8fff8;
            --ink: #17324d;
            --muted: #6b7a8f;
            --line: #dce8e4;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Nunito', sans-serif; }

        body {
            min-height: 100vh;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 1000px;
            min-height: 600px;
            background: white;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(23, 50, 77, 0.13);
            border: 1px solid var(--line);
        }

        /* Left Side */
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), #4fd1b6);
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            top: -100px;
            right: -100px;
        }
        .login-left::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            bottom: -60px;
            left: -60px;
        }
        .left-content { position: relative; z-index: 2; }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            text-decoration: none;
        }
        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }
        .brand-text {
            font-size: 26px;
            font-weight: 900;
            color: white;
        }

        .left-title {
            font-size: 32px;
            font-weight: 900;
            color: white;
            line-height: 1.1;
            margin-bottom: 15px;
        }
        .left-desc {
            color: rgba(255,255,255,0.75);
            font-size: 15px;
            line-height: 1.7;
            font-weight: 600;
            margin-bottom: 35px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }
        .feature-dot {
            width: 8px;
            height: 8px;
            background: rgba(255,255,255,0.6);
            border-radius: 50%;
            flex-shrink: 0;
        }
        .feature-item span {
            color: rgba(255,255,255,0.85);
            font-weight: 700;
            font-size: 14px;
        }

        /* Right Side */
        .login-right {
            width: 420px;
            padding: 50px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .login-title {
            font-size: 28px;
            font-weight: 900;
            color: var(--ink);
            margin-bottom: 5px;
        }
        .login-subtitle {
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .form-label {
            color: var(--ink);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .form-control {
            border: 1.5px solid var(--line) !important;
            border-radius: 14px !important;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: 600;
            color: var(--ink) !important;
            background: var(--cream) !important;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: var(--primary) !important;
            background: white !important;
            box-shadow: 0 0 0 4px rgba(22,160,133,0.1) !important;
        }
        .input-group-text {
            background: var(--cream) !important;
            border: 1.5px solid var(--line) !important;
            border-right: none !important;
            border-radius: 14px 0 0 14px !important;
            color: var(--primary) !important;
            font-size: 16px;
        }
        .input-group .form-control {
            border-left: none !important;
            border-radius: 0 14px 14px 0 !important;
        }
        .btn-login {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 13px;
            font-size: 15px;
            font-weight: 900;
            border-radius: 14px;
            transition: all 0.3s;
            margin-top: 8px;
            box-shadow: 0 14px 28px rgba(22,160,133,0.22);
        }
        .btn-login:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 18px 35px rgba(22,160,133,0.3);
        }
        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
        }
        .forgot-link:hover { color: var(--primary-dark); }
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--line);
        }
        .divider span { color: var(--muted); font-size: 12px; font-weight: 700; }
        .register-link {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }
        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 900;
        }
        .register-link a:hover { color: var(--primary-dark); }
        .back-link {
            text-align: center;
            margin-top: 15px;
        }
        .back-link a {
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: color 0.3s;
        }
        .back-link a:hover { color: var(--primary); }
        .error-msg {
            color: #e53e3e;
            font-size: 12px;
            font-weight: 700;
            margin-top: 5px;
        }
        .remember-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            margin: 0;
        }

        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { width: 100%; padding: 40px 25px; }
            .login-wrapper { border-radius: 24px; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    <!-- Left Side -->
    <div class="login-left">
        <div class="left-content">
            <a href="/" class="brand">
                <div class="brand-icon"><i class="fas fa-shield-heart"></i></div>
                <span class="brand-text">VacciTrack</span>
            </a>

            <h2 class="left-title">Protecting children,<br>one vaccine at a time.</h2>
            <p class="left-desc">VacciTrack makes vaccination management simple, safe, and accessible for every family.</p>

            <div class="feature-item">
                <div class="feature-dot"></div>
                <span>Easy hospital booking & scheduling</span>
            </div>
            <div class="feature-item">
                <div class="feature-dot"></div>
                <span>Real-time vaccination tracking</span>
            </div>
            <div class="feature-item">
                <div class="feature-dot"></div>
                <span>Downloadable vaccination reports</span>
            </div>
            <div class="feature-item">
                <div class="feature-dot"></div>
                <span>Secure & private health records</span>
            </div>
        </div>
    </div>

    <!-- Right Side -->
    <div class="login-right">
        <h2 class="login-title">Welcome back 👋</h2>
        <p class="login-subtitle">Login to your VacciTrack account</p>

        @if(session('status'))
            <div style="background:#e8fff8; border:1px solid #16a085; color:#0f766e; padding:12px 15px; border-radius:12px; font-size:13px; font-weight:700; margin-bottom:20px;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                           placeholder="Enter your email"
                           value="{{ old('email') }}" required>
                </div>
                @error('email')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">Password</label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    @endif
                </div>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control"
                           placeholder="Enter your password" required>
                </div>
                @error('password')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 d-flex align-items-center gap-2">
                <input type="checkbox" name="remember" id="remember"
                       style="accent-color:var(--primary); width:16px; height:16px;">
                <label for="remember" class="remember-label">Remember me</label>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-right-to-bracket me-2"></i> Login
            </button>
        </form>

        <div class="divider"><span>OR</span></div>

        <div class="register-link">
            Don't have an account? <a href="{{ route('register') }}">Register here</a>
        </div>

        <div class="back-link">
            <a href="/"><i class="fas fa-arrow-left me-1"></i> Back to Home</a>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>