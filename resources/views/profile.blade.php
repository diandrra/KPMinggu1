<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | PT INTI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            margin:0;
            background:#F4F8FC;
            font-family: Arial, Helvetica, sans-serif;
        }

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

        .profile-section{
            text-align:center;
            margin-bottom:20px;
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
            width:70px;
            height:70px;
            margin:auto;
            border-radius:50%;
            background:rgba(255,255,255,.12);
            border:3px solid rgba(255,255,255,.25);
            display:flex;
            justify-content:center;
            align-items:center;
            box-shadow:0 8px 20px rgba(0,0,0,.25);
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
            margin-top:10px;
            margin-bottom:0;
            font-size:17px;
        }

        .profile-section::after{
            content: none;
        }

        .sidebar-divider{
            border:none;
            border-top:1px solid rgba(255,255,255,.25);
            margin:0 0 15px;
        }

        .sidebar a.nav-link-item{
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

        .sidebar a.nav-link-item i{
            font-size:17px;
        }

        .sidebar a.nav-link-item:hover{
            background:rgba(255,255,255,.06);
            color:white;
        }

        .sidebar a.nav-link-item.active{
            background:#1565FF;
            color:white;
            font-weight:600;
            box-shadow:0 4px 14px rgba(21,101,255,.4);
        }

        .sidebar .logout-wrap{
            margin-top:auto;
            padding-top:15px;
        }

        .main{
            margin-left:250px;
            padding:30px;
        }

        .page-header{
            position:relative;
            overflow:hidden;
            border-radius:20px;
            padding:35px 50px;
            background:linear-gradient(120deg, #DCE9FB 0%, #B9D8FB 50%, #5B93F0 100%);
            margin-bottom:30px;
        }

        .page-header h1{
            color:#1E4FD6;
            font-weight:800;
            font-size:1.9rem;
            margin-bottom:6px;
            position:relative;
            z-index:2;
        }

        .page-header p{
            color:#4B5563;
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

        .alert-success-custom{
            background:#ECFDF5;
            border:1px solid #A7F3D0;
            color:#065F46;
            border-radius:12px;
            padding:14px 18px;
            margin-bottom:24px;
            font-size:.875rem;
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

        .alert-errors ul{
            margin-bottom:0;
            padding-left:18px;
        }

        .profile-card{
            background:white;
            border-radius:18px;
            box-shadow:0 3px 15px rgba(0,0,0,.06);
            padding:40px;
        }

        .profile-photo-wrap{
            display:flex;
            flex-direction:column;
            align-items:center;
            text-align:center;
            margin-bottom:35px;
        }

        .profile-photo-big{
            width:140px;
            height:140px;
            border-radius:50%;
            background:#EEF2FF;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            box-shadow:0 8px 25px rgba(0,0,0,.08);
            margin-bottom:16px;
            position:relative;
        }

        .profile-photo-big img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .profile-photo-big i{
            font-size:60px;
            color:#7C4DFF;
        }

        .profile-photo-wrap h4{
            font-weight:800;
            margin-bottom:2px;
        }

        .profile-photo-wrap p{
            color:#6B7280;
            margin-bottom:0;
        }

        .upload-photo-btn{
            display:inline-flex;
            align-items:center;
            gap:8px;
            border-radius:10px;
            border:1px dashed #C7CEDB;
            background:#FAFBFF;
            color:#374151;
            padding:9px 18px;
            font-size:.85rem;
            font-weight:600;
            cursor:pointer;
            margin-top:14px;
        }

        .upload-photo-btn:hover{
            background:#F1F3F9;
        }

        .remove-photo-btn{
            display:inline-flex;
            align-items:center;
            gap:8px;
            border-radius:10px;
            border:1px solid #FECACA;
            background:#FEF2F2;
            color:#DC2626;
            padding:9px 18px;
            font-size:.85rem;
            font-weight:600;
            cursor:pointer;
            margin-top:14px;
        }

        .remove-photo-btn:hover{
            background:#FEE2E2;
        }

        .upload-photo-btn small{
            display:block;
            color:#9CA3AF;
            font-weight:400;
        }

        hr.section-divider{
            border-top:1px solid #F1F3F9;
            margin:0 0 28px;
        }

        .info-section-title{
            font-weight:700;
            font-size:.8rem;
            text-transform:uppercase;
            letter-spacing:.5px;
            color:#7C4DFF;
            margin-bottom:18px;
            display:flex;
            align-items:center;
            gap:8px;
        }

        .info-row{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:14px 0;
            border-bottom:1px solid #F1F3F9;
        }

        .info-row:last-child{
            border-bottom:none;
        }

        .info-label{
            color:#6B7280;
            font-size:.875rem;
            display:flex;
            align-items:center;
            gap:8px;
        }

        .info-value{
            font-weight:600;
            color:#22262B;
        }

    </style>

</head>

<body>

<div class="sidebar">

    <div>

        <div class="sidebar-logo">
            <img src="{{ asset('logo-ptinti-removebg-preview.png') }}" alt="PT INTI Logo">
        </div>

       <div class="profile-section">

            <a href="/profile" class="profile-link">

                <div class="profile-img">
                    @if ($loggedInUser->photo ?? false)
                        <img src="{{ asset('storage/' . $loggedInUser->photo) }}" alt="Profile Photo">
                     @else
                        <i class="bi bi-person-fill"></i>
                    @endif
                </div>

            <h5 class="profile-name">
                {{ session('username') }}
            </h5>

        </a>

    </div>

        <a href="/dashboard" class="nav-link-item">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="/employees" class="nav-link-item">
            <i class="bi bi-people-fill"></i>
            Employees
        </a>

        <a href="/employees/create" class="nav-link-item">
            <i class="bi bi-person-plus-fill"></i>
            Add Employee
        </a>

    </div>

    <div class="logout-wrap">
        <a href="#" class="nav-link-item" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
    </div>

</div>

<div class="main">

    <div class="page-header">

        <div class="hero-dots">
            <span></span><span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span><span></span>
        </div>

        <div class="hero-circle-lg"></div>
        <div class="hero-circle-sm"></div>

        <h1>My Profile</h1>
        <p>View and manage your account information.</p>

    </div>

    @if (session('success'))
        <div class="alert-success-custom">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-card">

        <div class="profile-photo-wrap">

            <div class="profile-photo-big">
                @if ($user->photo ?? false)
                    <img src="{{ asset('storage/' . $user->photo) }}" alt="Profile Photo">
                @else
                    <i class="bi bi-person-fill"></i>
                @endif
            </div>

            <h4>{{ $user->username }}</h4>
            <p>{{ $user->email }}</p>

            <form action="/profile/photo" method="POST" enctype="multipart/form-data" id="photoForm">
                @csrf

                <div style="display:flex; gap:10px; align-items:center; justify-content:center;">

                    <label class="upload-photo-btn" for="photo" style="cursor:pointer;">
                        <i class="bi bi-camera-fill"></i>
                        Change Photo
                    </label>

                    @if ($user->photo ?? false)
                        <button type="button" class="remove-photo-btn" onclick="document.getElementById('deletePhotoForm').submit()">
                            <i class="bi bi-trash"></i>
                            Remove Photo
                        </button>
                    @endif

                </div>

                <input type="file" id="photo" name="photo" class="d-none" accept="image/*" onchange="document.getElementById('photoForm').submit()">

                <small>JPG or PNG, max 2MB</small>

            </form>

            @if ($user->photo ?? false)
                <form action="/profile/photo" method="POST" id="deletePhotoForm" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            @endif

        </div>

        <hr class="section-divider">

        <div class="info-section-title">
            <i class="bi bi-person-vcard"></i>
            Account Information
        </div>

        <div class="info-row">
            <div class="info-label">
                <i class="bi bi-person"></i>
                Username
            </div>
            <div class="info-value">{{ $user->username }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">
                <i class="bi bi-envelope"></i>
                Email
            </div>
            <div class="info-value">{{ $user->email }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">
                <i class="bi bi-calendar-check"></i>
                Joined
            </div>
            <div class="info-value">{{ $user->created_at->format('d M Y') }}</div>
        </div>

    </div>

</div>


<div class="modal fade logout-modal" id="logoutModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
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
        max-width:340px;
    }

    .logout-modal .modal-content{
        border:none;
        border-radius:18px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 15px 40px rgba(37,99,235,.15);
    }

    .logout-modal .modal-body{
        text-align:center;
        padding:26px 24px 16px;
    }

    .logout-modal h4{
        font-weight:700;
        font-size:1.25rem;
        color:#1D4ED8;
        margin-top:10px;
        margin-bottom:8px;
    }

    .logout-modal p{
        color:#6B7280;
        font-size:.9rem;
        line-height:1.5;
    }

    .logout-modal .modal-footer{
        border:none;
        justify-content:center;
        gap:10px;
        padding:0 24px 22px;
    }

    .logout-modal .btn{
        border-radius:10px;
        padding:7px 18px;
        font-size:.875rem;
        font-weight:600;
        border:none;
    }

    .logout-icon{
        width:58px;
        height:58px;
        margin:0 auto 14px;
        border-radius:50%;
        background:#EAF2FF;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .logout-icon i{
        font-size:26px;
        color:#2563EB;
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
        background:linear-gradient(135deg, #2563EB, #3B82F6);
        color:white;
    }

    .btn-confirm-logout:hover{
        opacity:.92;
        color:white;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>