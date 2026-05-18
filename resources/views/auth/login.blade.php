<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('img/pertamina-login.jpeg') no-repeat center center;
            background-size: cover;
            position: relative;
        }

        .login-card { 
            max-width: 400px;
            margin: auto;
            border-radius: 0;
            border: 1px solid rgba(255,255,255,0.3);

            /* PERBAIKAN UTAMA */
            background: rgba(255, 255, 255, 0.75);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .card-header {
            border-radius: 0;
            background: rgba(13, 110, 253, 0.8) !important;
        }

        .input-group-text {
            border-radius: 0;
            background: rgba(255,255,255,0.9);
        }

        .form-control {
            border-radius: 0;
            background: rgba(255,255,255,0.9);
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }

        .btn-primary {
            border-radius: 0;
        }

        #togglePassword {
            border-left: 0 !important;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="d-flex align-items-center justify-content-center vh-100">
    <div class="card login-card">

        <div class="card-header text-white text-center">
            <h4 class="mb-0">Login</h4>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            @if (session('failed'))
                <div class="alert alert-danger">{{ session ('failed')}}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if(session('info'))
                <div class="alert alert-danger">{{ session('info') }}</div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email" required autofocus>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                        
                        <span class="input-group-text" id="togglePassword">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                </div>

                <!-- Tombol Login -->
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>

                <!-- Lupa Password -->
                <div class="text-center">
                    <a href="{{ route('forgot.password') }}">Lupa Password?</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- JS -->
<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            password.type = 'password';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    });
</script>

</body>
</html>