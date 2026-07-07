<!DOCTYPE html>
<html>
<head>
    <title>Register | PT INTI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            margin:0;
            padding:0;
            min-height:100vh;
            position:relative;

            background:
                linear-gradient(135deg, rgba(91,147,240,.70), rgba(46,79,148,.65), rgba(24,47,94,.70)),
                url('{{ asset('bg-inti.png') }}');

            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
            font-family:'Segoe UI',sans-serif;
        }

        body::before{
            content:'';
            position:fixed;
            inset:0;
            pointer-events:none;

            background:
                radial-gradient(circle at top left, rgba(255,255,255,.15), transparent 40%),
                radial-gradient(circle at bottom right, rgba(166,0,255,.15), transparent 35%);

            backdrop-filter:blur(2px);
        }

        .logo-center{
            width:100px;
            margin-bottom:10px;
            filter:drop-shadow(0 8px 20px rgba(0,0,0,.18));
        }

        .company-name{
            color:white;
            font-weight:700;
            letter-spacing:2px;
            margin:0;
            font-size:28px;
            text-shadow:0 4px 15px rgba(0,0,0,.2);
        }

        .btn-gradient{
            background:linear-gradient(135deg,#1565FF,#4FA8FF);
            border:none;
            color:white;
            font-weight:600;
            border-radius:10px;
            padding:12px;
            transition:.3s;
        }

        .btn-gradient:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 25px rgba(21,101,255,.4);
            background:linear-gradient(135deg, #0E4DDB, #21BFFF, #6540FF);
            color:white;
        }

        .auth-link{
            text-decoration:none;
            font-weight:600;
            background:linear-gradient(135deg,#1565FF,#4FA8FF);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .auth-link:hover{
            opacity:.8;
        }

        .card-register{
            position:relative;
            z-index:2;
            border:1px solid rgba(255,255,255,.3);
            border-radius:25px;
            background:rgba(255,255,255,.95);
            backdrop-filter:blur(12px);
            box-shadow:0 20px 45px rgba(0,0,0,.18);
            padding:35px;
        }

        .input-group-text{
            background:white;
            border-right:none;
            border-radius:12px 0 0 12px;
        }

        .form-control{
            height:52px;
            border-radius:0 12px 12px 0;
            border:2px solid #E7EDFF;
            border-left:none;
            transition:.3s;
        }

        .form-control:focus{
            border-color:#31C8FF;
            box-shadow:0 0 0 .25rem rgba(49,200,255,.2);
        }

        .input-group{
            margin-bottom:16px;
        }

        .form-label{
            font-weight:600;
            color:#23356f;
            font-size:.9rem;
        }

        .alert-errors-custom{
            background:#FEF2F2;
            border:1px solid #FECACA;
            color:#B91C1C;
            border-radius:12px;
            padding:12px 16px;
            margin-bottom:16px;
            font-size:.85rem;
        }

        .alert-errors-custom ul{
            margin-bottom:0;
            padding-left:18px;
        }

        .footer-text{
            position:relative;
            z-index:2;
            color:rgba(255,255,255,.85);
            font-size:.8rem;
            text-align:center;
            margin-top:20px;
        }

        .toggle-password{
            background:white;
            border-left:none;
            border-radius:0 12px 12px 0;
            color:#9CA3AF;
            cursor:pointer;
            display:flex;
            align-items:center;
            padding:0 14px;
            border:2px solid #E7EDFF;
            border-left:none;
        }

        .toggle-password:hover{
            color:#374151;
        }

        .input-group:focus-within .toggle-password{
            border-color:#31C8FF;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:100vh; padding:30px 0;">

        <div class="col-md-4">

            <div class="text-center mb-4" style="position:relative; z-index:2;">
                <img src="{{ asset('logo-ptinti-removebg-preview.png') }}" class="logo-center" alt="PT INTI">
                <h3 class="company-name">PT INTI</h3>
            </div>

            <div class="card p-4 card-register">

                <h2 class="text-center fw-bold mb-1">Create Account ✨</h2>
                <p class="text-center text-muted small mb-4">Join PT INTI Employee System</p>

                @if ($errors->any())
                    <div class="alert-errors-custom">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/register">
                    @csrf

                    <label class="form-label">Username</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="Enter your username" required>
                    </div>

                    <label class="form-label">Email</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <label class="form-label">Password</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" id="register_password" name="password" class="form-control" placeholder="Enter your password" required>
                        <span class="toggle-password" onclick="togglePassword('register_password', this)">
                            <i class="bi bi-eye"></i>
                        </span>
                    </div>

                    <label class="form-label">Confirm Password</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <input type="password" id="register_password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter your password" required>
                        <span class="toggle-password" onclick="togglePassword('register_password_confirmation', this)">
                            <i class="bi bi-eye"></i>
                        </span>
                    </div>

                    <button type="submit" class="btn btn-gradient w-100 mt-2">Register</button>

                </form>

                @if (session('message'))
                    <p class="text-center text-success mt-3 mb-0">
                        {{ session('message') }}
                    </p>
                @endif

                <p class="text-center mt-3 mb-0">
                    Already have an account?
                    <a href="/login" class="auth-link">Login</a>
                </p>

            </div>

            <p class="footer-text">© {{ date('Y') }} PT INTI. All rights reserved.</p>

        </div>

    </div>
</div>

<script>
    function togglePassword(inputId, wrapperEl) {
        const input = document.getElementById(inputId);
        const icon = wrapperEl.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>