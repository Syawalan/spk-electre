<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register - THE CHOSEN ONE</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        /* CSS yang sudah ada */
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #2980b9, #6dd5fa);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .register-box h1 {
            margin-bottom: 10px;
            font-size: 22px;
            color: #2c3e50;
        }

        .register-box p {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .register-box input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .register-box .password-group {
            position: relative;
        }

        .register-box .toggle-password {
            position: absolute;
            right: 10px;
            top: 10px;
            cursor: pointer;
            font-size: 14px;
            color: #7f8c8d;
        }

        .register-box button {
            width: 100%;
            padding: 10px;
            background: #1abc9c;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .register-box button:hover {
            background: #16a085;
        }

        .register-box .signin {
            margin-top: 15px;
            font-size: 13px;
        }

        .register-box .signin a {
            color: #3498db;
            text-decoration: none;
        }

        /* 💡 CSS untuk Pesan Status */
        .alert {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: left;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>
    <div style="display: block">
        <div style="display: flex; flex-direction:column; align-items:center">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 50px; margin-bottom: 10px;">
            <h1 style="color: #1B211A">THE CHOSEN ONE</h1>
        </div>
        <div class="register-box">

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    Pendaftaran gagal. Periksa kembali input Anda.
                </div>
            @endif
            <h3 style="font-weight: 700; color:#1B211A;">WELCOME BACK</h3>
            <p>We missed you! Please enter your details.</p>

            <form method="POST" action="{{ url('/register') }}">
                @csrf
                <input type="email" name="email" placeholder="Enter your Email" required>
                @error('email')
                    <div class="alert-danger" style="margin-top:-10px; margin-bottom: 10px;">{{ $message }}</div>
                @enderror

                <input type="text" name="name" placeholder="What we should called you" required>
                @error('name')
                    <div class="alert-danger" style="margin-top:-10px; margin-bottom: 10px;">{{ $message }}</div>
                @enderror

                <div class="password-group">
                    <input type="password" name="password" id="password" placeholder="Enter Password" required>
                    <span class="toggle-password" onclick="togglePassword()">👁️</span>
                </div>
                @error('password')
                    <div class="alert-danger" style="margin-top:-10px; margin-bottom: 10px;">{{ $message }}</div>
                @enderror

                <button type="submit">Sign Up</button>
            </form>

            <div class="signin">
                Already have an Account? <a href="{{ url('/login') }}">Sign In</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>


{{-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register - THE CHOSEN ONE</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #2980b9, #6dd5fa);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .register-box h1 {
            margin-bottom: 10px;
            font-size: 22px;
            color: #2c3e50;
        }

        .register-box p {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .register-box input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .register-box .password-group {
            position: relative;
        }

        .register-box .toggle-password {
            position: absolute;
            right: 10px;
            top: 10px;
            cursor: pointer;
            font-size: 14px;
            color: #7f8c8d;
        }

        .register-box button {
            width: 100%;
            padding: 10px;
            background: #1abc9c;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .register-box button:hover {
            background: #16a085;
        }

        .register-box .signin {
            margin-top: 15px;
            font-size: 13px;
        }

        .register-box .signin a {
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div style="display: block">
        <div style="display: flex; flex-direction:column; align-items:center">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 50px; margin-bottom: 10px;">
            <h1 style="color: #1B211A">THE CHOSEN ONE</h1>
        </div>
        <div class="register-box">
            <h3 style="font-weight: 700; color:#1B211A;">WELCOME BACK</h3>
            <p>We missed you! Please enter your details.</p>

            <form method="POST" action="{{ url('/register') }}">
                @csrf
                <input type="email" name="email" placeholder="Enter your Email" required>
                <input type="text" name="name" placeholder="What we should called you" required>
                <div class="password-group">
                    <input type="password" name="password" id="password" placeholder="Enter Password" required>
                    <span class="toggle-password" onclick="togglePassword()">👁️</span>
                </div>
                <button type="submit">Sign Up</button>
            </form>

            <div class="signin">
                Already have an Account? <a href="{{ url('/login') }}">Sign In</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html> --}}
