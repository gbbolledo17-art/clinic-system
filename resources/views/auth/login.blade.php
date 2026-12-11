<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — NwSSU Clinic System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* --- Base & Background Setup --- */
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0d1117; 
            
            /* Your clinic background */
            background-image: url('{{ asset('images/clinic-bg.png') }}'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            overflow: hidden; 
        }

        /* Dark Overlay */
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(9, 14, 18, 0.88); 
            z-index: 1;
            backdrop-filter: blur(3px);
        }

        /* --- The Animated Glowing Pulse --- */
        .glow-container {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .glow-container::before {
            content: '';
            position: absolute;
            width: 140%; /* Made glow larger to match bigger card */
            height: 140%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 255, 136, 0.25) 0%, rgba(0, 255, 136, 0) 65%);
            animation: pulseGlow 4s infinite alternate ease-in-out;
            z-index: -1;
            pointer-events: none;
        }

        @keyframes pulseGlow {
            0% { transform: scale(0.95); opacity: 0.5; }
            100% { transform: scale(1.05); opacity: 1; }
        }

        /* --- Form Container (ENLARGED) --- */
        .login-card {
            width: 100%;
            max-width: 500px; /* INCREASED from 420px */
            border: 1px solid rgba(0, 255, 136, 0.2); 
            border-radius: 30px; /* Slightly rounder for the bigger size */
            background: rgba(13, 22, 26, 0.75); 
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 0 50px rgba(0, 255, 136, 0.1), 
                        inset 0 0 20px rgba(0, 255, 136, 0.05);
            padding: 55px 50px 60px; /* INCREASED padding */
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            text-align: center;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- Typography (ENLARGED) --- */
        .login-header h3 {
            font-weight: 900;
            color: #00ff88; 
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-size: 34px; /* INCREASED from 28px */
            text-shadow: 0 0 20px rgba(0, 255, 136, 0.7), 
                         0 0 40px rgba(0, 255, 136, 0.4); 
        }

        .login-header p {
            color: #8b9bb4;
            font-size: 16px; /* INCREASED from 14px */
            margin-bottom: 40px; 
            letter-spacing: 0.5px;
        }

        /* --- Input Fields (ENLARGED) --- */
        .form-control {
            background: rgba(255, 255, 255, 0.03); 
            border: 1px solid rgba(0, 255, 136, 0.3);
            border-radius: 50px; 
            padding: 16px 26px; /* INCREASED padding */
            color: #ffffff;
            font-size: 16px; /* INCREASED text size */
            margin-bottom: 24px; /* More breathing room */
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: #6c7a89;
        }

        .form-control:focus {
            background: rgba(0, 255, 136, 0.08); 
            border-color: #00ff88;
            box-shadow: 0 0 25px rgba(0, 255, 136, 0.25); 
            color: #ffffff;
            outline: none;
        }

        /* --- Checkbox & Links (ENLARGED) --- */
        .form-check {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 35px; 
            padding-left: 5px;
        }

        .form-check-label {
            color: #8b9bb4;
            font-size: 15px; /* INCREASED from 13px */
            cursor: pointer;
            margin-left: 10px;
        }

        .form-check-input {
            background-color: transparent;
            border: 1px solid rgba(0, 255, 136, 0.5);
            cursor: pointer;
            margin-top: 0;
            width: 20px; /* INCREASED from 16px */
            height: 20px; /* INCREASED from 16px */
        }

        .form-check-input:checked {
            background-color: #00ff88;
            border-color: #00ff88;
            box-shadow: 0 0 10px rgba(0, 255, 136, 0.5);
        }

        .forgot-link {
            color: #00ff88;
            text-decoration: none;
            font-size: 15px; /* INCREASED from 13px */
            transition: 0.3s;
            font-weight: 500;
        }
        .forgot-link:hover {
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.8);
            color: #00ff88;
        }

        /* --- Neon Login Button (ENLARGED) --- */
        .btn-login {
            width: 100%;
            border-radius: 50px;
            padding: 16px; /* INCREASED padding */
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: transparent;
            border: 1px solid #00ff88;
            color: #00ff88;
            transition: all 0.4s ease;
            font-size: 17px; /* INCREASED text size */
        }

        .btn-login:hover {
            background: #00ff88;
            color: #0d1117;
            box-shadow: 0 0 35px rgba(0, 255, 136, 0.6); 
            transform: translateY(-3px);
        }

        /* --- Alerts (ENLARGED) --- */
        .alert {
            border-radius: 12px;
            font-size: 14px; 
            border: none;
            margin-bottom: 25px;
            padding: 14px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        .alert-danger {
            background: rgba(255, 77, 77, 0.1);
            color: #ff4d4d;
            border: 1px solid rgba(255, 77, 77, 0.3);
        }
        .alert-success {
            background: rgba(0, 255, 136, 0.1);
            color: #00ff88;
            border: 1px solid rgba(0, 255, 136, 0.3);
            box-shadow: inset 0 0 10px rgba(0, 255, 136, 0.1);
        }
    </style>
</head>
<body>

<div class="glow-container">
    <div class="login-card">
        <div class="login-header">
            <h3>NwSSU - SJC CLINIC</h3>
            <p>login your Account</p>
        </div>

        <div class="login-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="text-start">
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Email Address"
                           required autofocus>
                    @error('email')
                        <div class="text-danger small mt-1 ps-4 mb-3" style="font-size: 13px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-start">
                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Password"
                           required>
                    @error('password')
                        <div class="text-danger small mt-1 ps-4 mb-3" style="font-size: 13px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check">
                    <div class="d-flex align-items-center">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Remember me</label>
                    </div>
                    <a href="#" class="forgot-link">Forgot?</a>
                </div>

                <button type="submit" class="btn btn-login">
                    Login
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html>