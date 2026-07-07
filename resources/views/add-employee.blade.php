<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee | PT INTI</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            margin:0;
            background:#F4F8FC;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* ===================== Sidebar ===================== */

        .sidebar{
            width:250px;
            height:100vh;
            background:linear-gradient(180deg, #5B93F0 0%, #2E4F94 40%, #182F5E 100%, #2E4F94 85%, #5B93F0 0%);
            position:fixed;
            left:0;
            top:0;
            color:white;
            padding:25px 15px;
            display:flex;
            flex-direction:column;
        }

        .sidebar-logo{
            text-align:center;
        }

        .sidebar-logo img{
            width:95px;
            display:block;
            margin:auto;
            filter:drop-shadow(0 3px 8px rgba(0,0,0,.35));
        }

        .sidebar h5{
            text-align:center;
            margin-top:8px;
            margin-bottom:20px;
            font-weight:bold;
            letter-spacing:0px;
        }

        /* Profile block */

        .profile-section{
            text-align:center;
            margin-bottom:0px;
        }

        .profile-link{
            text-decoration:none;
            display:block;
            transition:0.2s;
        }

        .profile-link:hover{
            opacity:.85;
        }

        .profile-img{
            width:100px;
            height:100px;
            margin:auto;
            border-radius:50%;
            background:rgba(255,255,255,.18);
            border:4px solid rgba(255,255,255,.35);
            display:flex;
            justify-content:center;
            align-items:center;
            box-shadow:0 8px 25px rgba(0,0,0,.2);
            overflow:hidden;
        }

        .profile-img img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .profile-img i{
            font-size:34px;
            color:white;
        }

        .profile-name{
            color:white;
            font-weight:700;
            margin-top:12px;
            margin-bottom:0;
            letter-spacing:0;
        }

        .profile-section::after{
            content:none;
            display:block;
            width:60px;
            height:4px;
            border-radius:20px;
            margin:15px auto 15px;
            background:rgba(255,255,255,.55);
        }

        /* Nav links */

        .sidebar a{
            display:flex;
            align-items:center;
            gap:12px;
            color:rgba(255,255,255,.65);
            text-decoration:none;
            padding:12px 16px;
            border-radius:10px;
            margin:4px 0;
            font-size:14px;
            transition:0.2s;
        }

        .sidebar a i{
            font-size:17px;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,.06);
            color:white;
        }

        .sidebar a.active{
            background:#1565FF;
            color:white;
            font-weight:600;
            box-shadow:0 4px 14px rgba(21,101,255,.4);
        }

        .sidebar .logout-wrap{
            margin-top:auto;
            padding-top:15px;
        }

        /* ===================== Main ===================== */

        .main{
            margin-left:250px;
            padding:30px;
        }

        /* Page header banner */

        .page-header{
            position:relative;
            overflow:hidden;
            border-radius:20px;
            padding:35px 50px;
            background: linear-gradient(180deg, #6D9EF8 0%, #5B93F0 22%, #4676D8 48%, #355DAF 72%, #2E4F94 100%);
            margin-bottom:30px;
        }

        .page-header .back-link{
            display:inline-flex;
            align-items:center;
            gap:6px;
            color:#3730A3;
            text-decoration:none;
            font-weight:600;
            font-size:.875rem;
            margin-bottom:12px;
            position:relative;
            z-index:2;
        }

        .page-header .back-link:hover{
            color:#1E4FD6;
        }

        .page-header h1{
            color:#fff;
            font-weight:800;
            font-size:1.9rem;
            margin-bottom:6px;
            position:relative;
            z-index:2;
        }

        .page-header p{
            color:#fff;
            margin-bottom:0;
            position:relative;
            z-index:2;
        }

        .hero-dots{
            position:absolute;
            top:30px;
            right:60px;
            display:grid;
            grid-template-columns:repeat(5, 12px);
            gap:10px;
            opacity:.5;
            z-index:1;
        }

        .hero-dots span{
            width:5px;
            height:5px;
            border-radius:50%;
            background:#5B6DFF;
            display:block;
        }

        .hero-circle-lg{
            position:absolute;
            right:-90px;
            bottom:-110px;
            width:240px;
            height:240px;
            border-radius:50%;
            background:rgba(255,255,255,.25);
            z-index:0;
        }

        .hero-circle-sm{
            position:absolute;
            right:110px;
            top:50px;
            width:45px;
            height:45px;
            border-radius:50%;
            border:7px solid rgba(255,255,255,.35);
            z-index:1;
        }

        /* Form card */

        .form-card{
            background:white;
            border-radius:18px;
            box-shadow:0 3px 15px rgba(0,0,0,.06);
            padding:35px 40px;
        }

        .form-card h5{
            font-weight:800;
            margin-bottom:4px;
        }

        .form-card .subtitle{
            color:#6B7280;
            font-size:.875rem;
            margin-bottom:28px;
        }

        .alert-errors{
            background:#FEF2F2;
            border:1px solid #FECACA;
            color:#B91C1C;
            border-radius:12px;
            padding:14px 18px;
            margin-bottom:24px;
            font-size:.875rem;
        }

        .alert-errors strong{
            display:block;
            margin-bottom:6px;
        }

        .alert-errors ul{
            margin-bottom:0;
            padding-left:18px;
        }

        .invalid-feedback{
            display:block;
            color:#EF4444;
            font-size:.8rem;
            margin-top:4px;
        }

        .form-control.is-invalid,
        .form-select.is-invalid{
            border-color:#EF4444;
        }

        .password-field{
            position:relative;
        }

        .password-field .form-control{
            padding-right:42px;
        }

        .password-field .toggle-password{
            position:absolute;
            right:14px;
            top:50%;
            transform:translateY(-50%);
            color:#9CA3AF;
            cursor:pointer;
            font-size:1rem;
        }

        .password-field .toggle-password:hover{
            color:#374151;
        }

        .form-section-title{
            font-weight:700;
            font-size:.8rem;
            text-transform:uppercase;
            letter-spacing:.5px;
            color:#7C4DFF;
            margin-bottom:16px;
            margin-top:8px;
            display:flex;
            align-items:center;
            gap:8px;
        }

        .form-section-title i{
            font-size:1rem;
        }

        .form-label{
            font-weight:600;
            font-size:.875rem;
            color:#374151;
            margin-bottom:6px;
        }

        .form-control,
        .form-select{
            border-radius:10px;
            border:1px solid #E5E7EB;
            padding:10px 14px;
            font-size:.9rem;
            background:#FAFBFF;
        }

        .form-control:focus,
        .form-select:focus{
            border-color:#7C4DFF;
            box-shadow:0 0 0 3px rgba(124,77,255,.12);
            background:white;
        }

        hr.section-divider{
            border-top:1px solid #F1F3F9;
            margin:28px 0;
        }

        .form-actions{
            display:flex;
            justify-content:flex-end;
            gap:12px;
            margin-top:10px;
        }

        .btn-cancel-form{
            background:#F1F3F9;
            color:#374151;
            border:none;
            border-radius:10px;
            padding:10px 24px;
            font-weight:600;
        }

        .btn-cancel-form:hover{
            background:#E5E7EB;
            color:#374151;
        }

        .btn-gradient{
            background:linear-gradient(135deg,#1E40FF,#3B82F6);
            border:none;
            color:white;
            border-radius:10px;
            padding:10px 24px;
            font-weight:600;
        }

        .btn-gradient:hover{
            opacity:.92;
            color:white;
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div>

        <div class="sidebar-logo">
            <img src="{{ asset('logo-ptinti-removebg-preview.png') }}" alt="PT INTI Logo">
        </div>

        <div class="profile-section" style="text-align:center; margin-bottom:0px;">

            <a href="/profile" style="text-decoration:none; display:flex; flex-direction:column; align-items:center;">

                <div style="width:70px; height:70px; border-radius:50%; background:rgba(255,255,255,.12); border:3px solid rgba(255,255,255,.25); display:flex; justify-content:center; align-items:center; overflow:hidden; box-shadow:0 8px 20px rgba(0,0,0,.25);">
                    @if ($loggedInUser->photo ?? false)
                        <img src="{{ asset('storage/' . $loggedInUser->photo) }}" alt="Profile Photo" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                    @else
                        <i class="bi bi-person-fill" style="font-size:34px; color:white;"></i>
                    @endif
                </div>

                <h5 class="profile-name">
                    {{ session('username') }}
                </h5>

            </a>

        </div>

        <a href="/dashboard">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="/employees">
            <i class="bi bi-people-fill"></i>
            Employees
        </a>

        <a href="/employees/create" class="active">
            <i class="bi bi-person-plus-fill"> </i>
            Add Employee
        </a>

    </div>

    <!-- Logout di bawah -->
    <div class="logout-wrap">

        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

</div>

<!-- MAIN -->

<div class="main">

    <div class="page-header">

        <div class="hero-dots">
            <span></span><span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span><span></span>
        </div>

        <div class="hero-circle-lg"></div>
        <div class="hero-circle-sm"></div>

        <h1>Add New Employee</h1>
        <p>Fill in the details below to add a new employee to the system.</p>

    </div>

    <div class="form-card">

        <h5>Employee Information</h5>
        <p class="subtitle">Please fill in all required fields marked with *</p>

        @if ($errors->any())
            <div class="alert-errors">
                <strong>Please fix the following before saving:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/employees" method="POST">
            @csrf

            <div class="form-section-title">
                <i class="bi bi-person-vcard"></i>
                Personal Details
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control @error('full_name') is-invalid @enderror" placeholder="e.g. Diandra Lestari" required>
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Username *</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" placeholder="e.g. diandra" required>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="e.g. diandra@ptinti.co.id" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="e.g. 0812xxxxxxx">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-section-title">
                <i class="bi bi-briefcase"></i>
                Employment Details
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Department *</label>
                    <select name="department" class="form-select" required>
                        <option value="" selected disabled>Select department</option>
                        <option>IT</option>
                        <option>Human Resources</option>
                        <option>Finance</option>
                        <option>Marketing</option>
                        <option>Operations</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Position *</label>
                    <input type="text" name="position" class="form-control" placeholder="e.g. UI/UX Designer" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Join Date *</label>
                    <input type="date" name="join_date" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Employment Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="" selected disabled>Select status</option>
                        <option>Full-time</option>
                        <option>Part-time</option>
                        <option>Contract</option>
                        <option>Intern</option>
                    </select>
                </div>

            </div>

            <hr class="section-divider">

            <div class="form-section-title">
                <i class="bi bi-shield-lock"></i>
                Account Access
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password *</label>
                    <div class="password-field">
                        <input type="password" id="new_emp_password" name="password" class="form-control" placeholder="Enter password" required>
                        <i class="bi bi-eye toggle-password" onclick="togglePassword('new_emp_password', this)"></i>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password *</label>
                    <div class="password-field">
                        <input type="password" id="new_emp_password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
                        <i class="bi bi-eye toggle-password" onclick="togglePassword('new_emp_password_confirmation', this)"></i>
                    </div>
                </div>

            </div>

            <div class="form-actions">

                <a href="/dashboard" class="btn btn-cancel-form">
                    Cancel
                </a>

                <button type="submit" class="btn btn-gradient">
                    <i class="bi bi-check-circle"></i>
                    Save Employee
                </button>

            </div>

        </form>

    </div>

    <div class="footer-credit">
        <i class="bi bi-github"></i>
        Designed & Developed by
        <a href="https://github.com/diandrra" target="_blank">
            @diandrra
        </a>
    </div>

</div>

<!-- LOGOUT CONFIRMATION MODAL -->

<div class="modal fade logout-modal" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-body">

                <div class="logout-icon">
                    <i class="bi bi-box-arrow-right"></i>
                </div>

                <h4>Log Out?</h4>

                <p>Are you sure you want to log out of your account?</p>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    No, Stay
                </button>

                <a href="/logout" class="btn btn-confirm-logout">
                    Yes, Logout
                </a>

            </div>

        </div>
    </div>
</div>

<style>
    .logout-modal .modal-dialog{
        max-width:320px;
    }

    .logout-modal .modal-content{
        border:none;
        border-radius:16px;
        overflow:hidden;
        box-shadow:0 15px 40px rgba(0,0,0,.2);
    }

    .logout-modal .modal-body{
        text-align:center;
        padding:26px 22px 16px;
    }

    .logout-icon{
        width:52px;
        height:52px;
        margin:0 auto 14px;
        border-radius:50%;
        background:#FEE2E2;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .logout-icon i{
        font-size:24px;
        color:#EF4444;
    }

    .logout-modal h4{
        font-weight:800;
        font-size:1.05rem;
        margin-bottom:6px;
    }

    .logout-modal p{
        color:#6B7280;
        font-size:.875rem;
        margin-bottom:0;
    }

    .logout-modal .modal-footer{
        border:none;
        padding:0 22px 22px;
        justify-content:center;
        gap:10px;
    }

    .logout-modal .btn{
        border-radius:10px;
        padding:7px 18px;
        font-size:.875rem;
        font-weight:600;
        border:none;
    }

    .btn-cancel{
        background:#F1F3F9;
        color:#374151;
    }

    .btn-cancel:hover{
        background:#E5E7EB;
        color:#374151;
    }

    .btn-confirm-logout{
        background:linear-gradient(90deg,#EF4444,#DC2626);
        color:white;
    }

    .btn-confirm-logout:hover{
        opacity:.92;
        color:white;
    }

    .footer-credit{
        text-align: center;
        margin-top: 25px;
        margin-bottom: 10px;
        font-size: 13px;
        color: #6B7280;
        }

        .footer-credit a{
        color: #2E4F94;
        font-weight: 600;
        text-decoration: none;
        }

        .footer-credit a:hover{
        color: #5B93F0;
        text-decoration: underline;
        }
    
</style>

<!-- Bootstrap JS (required for modal) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Toggle a password field between hidden (dots) and visible (plain text)
    function togglePassword(inputId, iconEl) {
        const input = document.getElementById(inputId);

        if (input.type === 'password') {
            input.type = 'text';
            iconEl.classList.remove('bi-eye');
            iconEl.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            iconEl.classList.remove('bi-eye-slash');
            iconEl.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>