<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | VacciTrack</title>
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

        .register-wrapper {
            display: flex;
            width: 100%;
            max-width: 1000px;
            background: white;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(23, 50, 77, 0.13);
            border: 1px solid var(--line);
        }

        /* Left Side */
        .register-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), #4fd1b6);
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .register-left::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            top: -100px;
            right: -100px;
        }
        .register-left::after {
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
            font-size: 30px;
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
        .role-info {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 12px;
        }
        .role-info h6 {
            color: white;
            font-weight: 900;
            margin-bottom: 4px;
            font-size: 14px;
        }
        .role-info p {
            color: rgba(255,255,255,0.7);
            font-size: 12px;
            font-weight: 600;
            margin: 0;
        }
        .role-info i {
            color: rgba(255,255,255,0.8);
            margin-right: 8px;
        }

        /* Right Side */
        .register-right {
            width: 450px;
            padding: 40px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
            overflow-y: auto;
        }

        .register-title {
            font-size: 26px;
            font-weight: 900;
            color: var(--ink);
            margin-bottom: 5px;
        }
        .register-subtitle {
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 25px;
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
            padding: 11px 15px;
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
        .form-select {
            border: 1.5px solid var(--line) !important;
            border-radius: 14px !important;
            padding: 11px 15px;
            font-size: 14px;
            font-weight: 600;
            color: var(--ink) !important;
            background: var(--cream) !important;
            transition: all 0.3s;
        }
        .form-select:focus {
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
        .hospital-fields {
            background: var(--mint);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .hospital-fields-title {
            font-size: 13px;
            font-weight: 900;
            color: var(--primary-dark);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-register {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 13px;
            font-size: 15px;
            font-weight: 900;
            border-radius: 14px;
            transition: all 0.3s;
            margin-top: 5px;
            box-shadow: 0 14px 28px rgba(22,160,133,0.22);
        }
        .btn-register:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 18px 35px rgba(22,160,133,0.3);
        }
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 18px 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--line);
        }
        .divider span { color: var(--muted); font-size: 12px; font-weight: 700; }
        .login-link {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }
        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 900;
        }
        .login-link a:hover { color: var(--primary-dark); }
        .back-link {
            text-align: center;
            margin-top: 12px;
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

        @media (max-width: 768px) {
            .register-left { display: none; }
            .register-right { width: 100%; padding: 35px 25px; }
            .register-wrapper { border-radius: 24px; }
        }
    </style>
</head>
<body>

<div class="register-wrapper">

    <!-- Left Side -->
    <div class="register-left">
        <div class="left-content">
            <a href="/" class="brand">
                <div class="brand-icon"><i class="fas fa-shield-heart"></i></div>
                <span class="brand-text">VacciTrack</span>
            </a>

            <h2 class="left-title">Join thousands of families protecting their children.</h2>
            <p class="left-desc">Create your account and start managing vaccinations the smart way.</p>

            <div class="role-info">
                <h6><i class="fas fa-baby"></i> Registering as Parent?</h6>
                <p>Add your children, book hospitals, and track their vaccination history easily.</p>
            </div>
            <div class="role-info">
                <h6><i class="fas fa-hospital"></i> Registering as Hospital?</h6>
                <p>Manage bookings and update vaccination status for your patients.</p>
            </div>
        </div>
    </div>

    <!-- Right Side -->
    <div class="register-right">
        <h2 class="register-title">Create Account </h2>
        <p class="register-subtitle">Join VacciTrack today — it's free!</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="name" class="form-control"
                           placeholder="Enter your full name"
                           value="{{ old('name') }}" required>
                </div>
                @error('name')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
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

            <!-- Role -->
            <div class="mb-3">
                <label class="form-label">Register As</label>
                <select name="role" class="form-select" required onchange="toggleHospitalFields()">
                    <option value="">-- Select Role --</option>
                    <option value="parent" {{ old('role') == 'parent' ? 'selected' : '' }}>
                        👨‍👧 Parent
                    </option>
                    <option value="hospital" {{ old('role') == 'hospital' ? 'selected' : '' }}>
                        🏥 Hospital
                    </option>
                </select>
                @error('role')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Hospital Fields -->
            <div id="hospital-fields" class="hospital-fields" style="display:none;">
                <div class="hospital-fields-title">
                    <i class="fas fa-hospital"></i> Hospital Details
                </div>

                <div class="mb-2">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control"
                           placeholder="Enter phone number"
                           value="{{ old('phone') }}">
                    @error('phone')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-2">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control"
                           placeholder="Enter hospital address"
                           value="{{ old('address') }}">
                    @error('address')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-0">
                    <label class="form-label">Location / City</label>
                    <input type="text" name="location" class="form-control"
                           placeholder="Enter city or location"
                           value="{{ old('location') }}">
                    @error('location')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control"
                           placeholder="Create a password" required>
                </div>
                @error('password')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Confirm your password" required>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus me-2"></i> Create Account
            </button>
        </form>

        <div class="divider"><span>OR</span></div>

        <div class="login-link">
            Already have an account? <a href="{{ route('login') }}">Login here</a>
        </div>

        <div class="back-link">
            <a href="/"><i class="fas fa-arrow-left me-1"></i> Back to Home</a>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleHospitalFields() {
        var role = document.getElementById ? document.querySelector('[name="role"]').value : '';
        var fields = document.getElementById('hospital-fields');
        if (role === 'hospital') {
            fields.style.display = 'block';
        } else {
            fields.style.display = 'none';
        }
    }

    window.onload = function() {
        toggleHospitalFields();
    }
</script>
</body>
</html>