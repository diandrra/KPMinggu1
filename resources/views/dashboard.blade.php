<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | PT INTI</title>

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
            margin-top:12px;
            margin-bottom:0;
        }

        .profile-section::after{
            content:none;
        }

        .sidebar-divider{
            border:none;
            border-top:1px solid rgba(255,255,255,.25);
            margin:0 0 15px;
        }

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

        .sidebar > div > a > i {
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

        .main{
            margin-left:250px;
            padding:30px;
        }

        .hero-banner{
            position:relative;
            overflow:hidden;
            border-radius:20px;
            padding:45px 50px;
            background: linear-gradient(180deg, #6D9EF8 0%, #5B93F0 22%, #4676D8 48%, #355DAF 72%, #2E4F94 100%);
        }

        .hero-banner h1{
            color:#fff;
            font-weight:800;
            font-size:2.2rem;
            margin-bottom:6px;
        }

        .hero-banner h3{
            color:#fff;
            font-weight:700;
            margin-bottom:18px;
        }

        .hero-divider{
            width:55px;
            height:5px;
            border-radius:20px;
            background:linear-gradient(90deg,#1E4FD6,#8B5CF6);
            margin-bottom:18px;
        }

        .hero-banner p{
            color:#4B5563;
            margin-bottom:0;
            position:relative;
            z-index:2;
        }

        .hero-dots{
            position:absolute;
            top:35px;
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
            width:280px;
            height:280px;
            border-radius:50%;
            background:rgba(255,255,255,.25);
            z-index:0;
        }

        .hero-circle-sm{
            position:absolute;
            right:110px;
            top:60px;
            width:55px;
            height:55px;
            border-radius:50%;
            border:8px solid rgba(255,255,255,.35);
            z-index:1;
        }

        .welcome{
            margin-top:30px;
        }

        .welcome h2{
            font-weight:800;
        }

        .card-dashboard{
            border:none;
            border-left:5px solid transparent;
            border-radius:18px;
            box-shadow:0 3px 15px rgba(0,0,0,.06);
            overflow:hidden;
            position:relative;
        }

        .card-dashboard.accent-blue{ border-left-color:#2F6BFF; }
        .card-dashboard.accent-purple{ border-left-color:#2F6BFF; }
        .card-dashboard.accent-green{ border-left-color:#2F6BFF; }

        .card-dashboard .card-body{
            padding:20px;
            display:flex;
            align-items:center;
            gap:14px;
        }

        .icon-box{
            width:50px;
            height:50px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }

        .icon-box.blue,
        .icon-box.purple,
        .icon-box.green{  background:#DCE8FF;
        }

        .icon-box i{
            font-size:22px;
        }

        .icon-box.blue i,
        .icon-box.purple i,
        .icon-box.green i{ color:#355DAF;
        }

        .card-dashboard h2{
            font-weight:800;
            font-size:1.5rem;
            margin-bottom:2px;
        }

        .card-dashboard p{
            color:#6B7280;
            font-size:.8rem;
            margin-bottom:0;
        }

        .btn-gradient{
            background:linear-gradient(135deg,#1E40FF,#3B82F6);
            border:none;
            color:white;
            border-radius:12px;
            padding:10px 22px;
            font-weight:600;
        }

        .btn-gradient:hover{
            opacity:.92;
            color:white;
        }

        .search-bar{
            position:relative;
            display:flex;
            align-items:center;
            background:white;
            border-radius:12px;
            box-shadow:0 3px 15px rgba(0,0,0,.06);
            padding:0 16px;
        }

        .search-bar i.bi-search{
            color:#9CA3AF;
            font-size:16px;
            margin-right:10px;
        }

        .search-bar input{
            border:none;
            outline:none;
            padding:12px 0;
            font-size:.9rem;
            flex:1;
            background:transparent;
        }

        .search-bar input::placeholder{
            color:#9CA3AF;
        }

        .search-bar .clear-search{
            color:#9CA3AF;
            font-size:18px;
            display:flex;
            align-items:center;
            text-decoration:none;
        }

        .search-bar .clear-search:hover{
            color:#EF4444;
        }

        .table-card{
            background:white;
            border-radius:18px;
            box-shadow:0 3px 15px rgba(0,0,0,.06);
            overflow:hidden;
            padding:10px;
        }

        .table-scroll{
            overflow-x:auto;
        }

        .table-scroll::-webkit-scrollbar{
            height:8px;
        }

        .table-scroll::-webkit-scrollbar-thumb{
            background:#D1D5DB;
            border-radius:10px;
        }

        .table-scroll::-webkit-scrollbar-track{
            background:transparent;
        }

        .table{
            background:white;
            margin-bottom:0;
        }

        .table thead th{
            background:#EEF2FF;
            color:#3730A3;
            border:none;
            font-weight:700;
            padding:14px 16px;
        }

        .table tbody td{
            vertical-align:middle;
            padding:14px 16px;
            border-color:#F1F3F9;
        }

        .btn-action{
            width:34px;
            height:34px;
            border-radius:8px;
            border:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }

        .btn-edit{
            background:#FBBF24;
            color:white;
        }

        .btn-delete{
            background:#EF4444;
            color:white;
        }

        /* Pagination */

        .pagination-wrap{
            margin-top:20px;
        }

        .pagination-wrap .pagination{
            gap:6px;
            margin-bottom:0;
        }

        .pagination-wrap .page-link{
            border:none;
            border-radius:10px !important;
            color:#4B5563;
            font-weight:600;
            padding:8px 14px;
            box-shadow:0 2px 8px rgba(0,0,0,.05);
        }

        .pagination-wrap .page-link:hover{
            background:#EEF2FF;
            color:#1565FF;
        }

        .pagination-wrap .page-item.active .page-link{
            background:linear-gradient(135deg,#1E40FF,#3B82F6);
            color:white;
            box-shadow:0 4px 12px rgba(30,64,255,.3);
        }

        .pagination-wrap .page-item.disabled .page-link{
            color:#D1D5DB;
            background:#F9FAFB;
            box-shadow:none;
        }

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

        .edit-modal-content{
            border:none;
            border-radius:18px;
            overflow:hidden;
        }

        .edit-modal-header{
            border:none;
            padding:22px 28px 10px;
        }

        .edit-modal-header .modal-title{
            font-weight:800;
            display:flex;
            align-items:center;
            gap:8px;
            color:#22262B;
        }

        .edit-modal-header .modal-title i{
            color:#7C4DFF;
        }

        #editEmployeeForm .modal-body{
            padding:10px 28px 5px;
        }

        #editEmployeeForm .form-label{
            font-weight:600;
            font-size:.875rem;
            color:#374151;
            margin-bottom:6px;
        }

        #editEmployeeForm .form-control,
        #editEmployeeForm .form-select{
            border-radius:10px;
            border:1px solid #E5E7EB;
            padding:9px 14px;
            font-size:.9rem;
            background:#FAFBFF;
        }

        #editEmployeeForm .form-control:focus,
        #editEmployeeForm .form-select:focus{
            border-color:#7C4DFF;
            box-shadow:0 0 0 3px rgba(124,77,255,.12);
            background:white;
        }

        .edit-modal-footer{
            border:none;
            padding:10px 28px 24px;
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

</head>

<body>

<div class="sidebar">

    <div>

        <div class="sidebar-logo">
            <img src="{{ asset('logo-ptinti-removebg-preview.png') }}" alt="PT INTI Logo">
        </div>

        <div class="profile-section">

            <a href="/profile" style="text-decoration:none; display:flex; flex-direction:column; align-items:center;">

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

        <a href="/dashboard" class="active">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="/employees">
            <i class="bi bi-people-fill"></i>
            Employees
        </a>

        <a href="/employees/create">
            <i class="bi bi-person-plus-fill"></i>
            Add Employee
        </a>

    </div>

    <div class="logout-wrap">

        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

</div>

<div class="main">

    <div class="hero-banner">

        <div class="hero-dots">
            <span></span><span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span><span></span>
        </div>

        <div class="hero-circle-lg"></div>
        <div class="hero-circle-sm"></div>

        <h1>PT INTI</h1>
        <h3>Employee Management System</h3>

    </div>

    <div class="welcome">

        <h2>Welcome Back, {{ session('username') }} 👋</h2>

        <p class="text-muted">
            Manage employee information easily.
        </p>

    </div>

    <div class="row g-3">

        <div class="col-md-4 col-6">

            <div class="card card-dashboard accent-blue">

                <div class="card-body">

                    <div class="icon-box blue">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div>
                        <h2>{{ $totalEmployees }}</h2>

                        <p>Total Employees</p>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-4 col-6">

            <div class="card card-dashboard accent-green">

                <div class="card-body">

                    <div class="icon-box green">
                        <i class="bi bi-building"></i>
                    </div>

                    <div>
                        <h2>{{ $totalDepartments }}</h2>

                        <p>Departments</p>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-4 col-6">

            <div class="card card-dashboard accent-purple">

                <div class="card-body">

                    <div class="icon-box purple">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>

                    <div>
                        <h2>{{ $totalPositions }}</h2>

                        <p>Positions</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <br><br>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

        <h4 class="mb-0">Employee List</h4>

        <a href="/employees/create" class="btn btn-gradient">

            <i class="bi bi-plus-circle"></i>

            Add Employee

        </a>

    </div>

    <br>

    <form action="/dashboard" method="GET" class="search-bar">

        <i class="bi bi-search"></i>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, username, email, phone, department, position, or status...">

        @if (request('search'))
            <a href="/dashboard" class="clear-search" title="Clear search">
                <i class="bi bi-x-circle-fill"></i>
            </a>
        @endif

    </form>

    <br>

    <div class="table-card">
        
        <div class="table-scroll">

        <table class="table table-hover mb-0">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Full Name</th>

                    <th>Username</th>

                    <th>Department</th>

                    <th>Position</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse ($employees as $employee)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $employee->full_name }}</td>

                    <td>{{ $employee->username }}</td>

                    <td>{{ $employee->department }}</td>

                    <td>{{ $employee->position }}</td>

                    <td>

                        <button type="button"
                            class="btn-action btn-edit"
                            data-bs-toggle="modal"
                            data-bs-target="#editEmployeeModal"
                            data-id="{{ $employee->id }}"
                            data-full_name="{{ $employee->full_name }}"
                            data-username="{{ $employee->username }}"
                            data-email="{{ $employee->email }}"
                            data-phone="{{ $employee->phone }}"
                            data-department="{{ $employee->department }}"
                            data-position="{{ $employee->position }}"
                            data-join_date="{{ $employee->join_date->format('Y-m-d') }}"
                            data-status="{{ $employee->status }}">

                            <i class="bi bi-pencil-square"></i>

                        </button>

                        <button type="button"
                            class="btn-action btn-delete"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteEmployeeModal"
                            data-id="{{ $employee->id }}"
                            data-name="{{ $employee->full_name }}">

                            <i class="bi bi-trash"></i>

                        </button>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center text-muted py-4">
                        @if (request('search'))
                            No employees match "<strong>{{ request('search') }}</strong>".
                        @else
                            No employees yet. Click "Add Employee" to add one.
                        @endif
                    </td>

                </tr>

                @endforelse

            </tbody>
        
        </div>

        </table>

    </div>

    <div class="pagination-wrap">
        {{ $employees->links() }}
    </div>

    <div class="footer-credit">
        <i class="bi bi-github"></i>
        Designed & Developed by
        <a href="https://github.com/diandrra" target="_blank">
            @diandrra
        </a>
    </div>

</div>

<div class="modal fade" id="editEmployeeModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content edit-modal-content">

            <div class="modal-header edit-modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square"></i>
                    Edit Employee
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editEmployeeForm" method="POST" action="/employees">
                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" id="edit_full_name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" id="edit_username" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" id="edit_phone" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department *</label>
                            <select name="department" id="edit_department" class="form-select" required>
                                <option value="" disabled>Select department</option>
                                <option>IT</option>
                                <option>Human Resources</option>
                                <option>Finance</option>
                                <option>Marketing</option>
                                <option>Operations</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Position *</label>
                            <input type="text" name="position" id="edit_position" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Join Date *</label>
                            <input type="date" name="join_date" id="edit_join_date" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employment Status *</label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="" disabled>Select status</option>
                                <option>Full-time</option>
                                <option>Part-time</option>
                                <option>Contract</option>
                                <option>Intern</option>
                            </select>
                        </div>

                    </div>

                </div>

                <div class="modal-footer edit-modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-check-circle"></i>
                        Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade logout-modal" id="deleteEmployeeModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-body">

                <div class="logout-icon">
                    <i class="bi bi-trash"></i>
                </div>

                <h4>Delete Employee?</h4>

                <p>Are you sure you want to delete <strong id="delete_employee_name"></strong>? This action cannot be undone.</p>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    No, Keep
                </button>

                <form id="deleteEmployeeForm" method="POST" action="/employees">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-confirm-logout">
                        Yes, Delete
                    </button>
                </form>

            </div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.getElementById('editEmployeeModal').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');

        document.getElementById('editEmployeeForm').action = '/employees/' + id;

        document.getElementById('edit_full_name').value = button.getAttribute('data-full_name');
        document.getElementById('edit_username').value = button.getAttribute('data-username');
        document.getElementById('edit_email').value = button.getAttribute('data-email');
        document.getElementById('edit_phone').value = button.getAttribute('data-phone');
        document.getElementById('edit_department').value = button.getAttribute('data-department');
        document.getElementById('edit_position').value = button.getAttribute('data-position');
        document.getElementById('edit_join_date').value = button.getAttribute('data-join_date');
        document.getElementById('edit_status').value = button.getAttribute('data-status');
    });

    document.getElementById('deleteEmployeeModal').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');

        document.getElementById('deleteEmployeeForm').action = '/employees/' + id;
        document.getElementById('delete_employee_name').textContent = name;
    });
</script>

</body>
</html>