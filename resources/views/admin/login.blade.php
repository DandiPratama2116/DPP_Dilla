<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>HangSpot Admin Login</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f8f6f2;
        }

        .container {
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }

        .card {
            display: flex;
            width: 900px;
            background: F5F2F0;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        /* ===== LEFT ===== */
        .left {
            width: 50%;
            padding: 48px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .brand img {
            height: 3.8em;
            width: auto;
        }

        .brand span {
            font-weight: 600;
            font-size: 16px;
        }

        .welcome {
            margin: 6px 0 4px;
            font-size: 24px;
        }

        .subtitle {
            margin: 0 0 32px;
            color: #94A3B8;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
            color: #94A3B8;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #334155;
            background: #E6DFDB;
            margin-top: 6px;
            box-sizing: border-box;
        }

        /* ===== PASSWORD EYE (FIX RAPI) ===== */
        .password-group {
            position: relative;
        }

        .password-group input {
            padding-right: 44px; /* space untuk icon mata */
        }

        .password-group .toggle {
            position: absolute;
            right: 14px;
            bottom: 14px;       /* sejajar dengan tengah input */
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .password-group .toggle svg {
            width: 20px;
            height: 20px;
            stroke: #999;
            fill: none;
            stroke-width: 2;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #f57c2c;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
        }

        /* ===== RIGHT ===== */
        .right {
            width: 50%;
        }

        .right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .error {
            background: #ffe2e2;
            color: #b10000;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">

        <!-- LEFT -->
        <div class="left">

            <div class="brand">
                <img src="{{ asset('icons/hangspot.png') }}" alt="HangSpot">
                <span>HangSpot Admin</span>
            </div>

            <h2 class="welcome">Selamat Datang, Admin</h2>
            <p class="subtitle">Masuk untuk mengelola konten dan pengguna.</p>

            @if(session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.authenticate') }}">
                @csrf

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username">
                </div>

                <div class="form-group password-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" placeholder="Masukkan password">

                    <span class="toggle" onclick="togglePassword()">
                        <!-- eye-off -->
                        <svg id="eye-off" viewBox="0 0 24 24">
                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                            <line x1="3" y1="3" x2="21" y2="21"/>
                        </svg>

                        <!-- eye-on -->
                        <svg id="eye-on" viewBox="0 0 24 24" style="display:none">
                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </span>
                </div>

                <button type="submit">Login</button>
            </form>
        </div>

        <!-- RIGHT -->
        <div class="right">
            <img src="{{ asset('login-food.jpg') }}" alt="Food">
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById('password');
    const eyeOn = document.getElementById('eye-on');
    const eyeOff = document.getElementById('eye-off');

    if (pass.type === 'password') {
        pass.type = 'text';
        eyeOn.style.display = 'block';
        eyeOff.style.display = 'none';
    } else {
        pass.type = 'password';
        eyeOn.style.display = 'none';
        eyeOff.style.display = 'block';
    }
}
</script>

</body>
</html>
