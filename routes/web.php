<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use App\Models\Employee;

Route::get('/', function () {
    return redirect('/login');
});

// Login
Route::get('/login',[AuthController::class,'login']);
Route::post('/login',[AuthController::class,'prosesLogin']);

// Register
Route::get('/register',[AuthController::class,'register']);
Route::post('/register',[AuthController::class,'prosesRegister']);

// Dashboard
Route::get('/dashboard', function () {

    if (!session()->has('logged_in')) {
        return redirect('/login');
    }

    $search = request('search');

    $totalEmployees = Employee::count();
    $totalDepartments = Employee::distinct('department')->count('department');
    $totalPositions = Employee::distinct('position')->count('position');
    $newThisMonth = Employee::whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->count();

    $employees = Employee::when($search, function ($query) use ($search) {
            $query->where('full_name', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('department', 'like', "%{$search}%")
                ->orWhere('position', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(6)
        ->withQueryString();

    return view('dashboard', compact('employees', 'totalEmployees', 'totalDepartments', 'totalPositions', 'newThisMonth'));

});

Route::get('/employees', [EmployeeController::class, 'index']);
Route::get('/employees/create', [EmployeeController::class, 'create']);
Route::post('/employees', [EmployeeController::class, 'store']);
Route::put('/employees/{employee}', [EmployeeController::class, 'update']);
Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy']);

// Profile
Route::get('/profile', [ProfileController::class, 'show']);
Route::post('/profile/photo', [ProfileController::class, 'updatePhoto']);
Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto']);
Route::post('/profile/password', [ProfileController::class, 'updatePassword']);

// Logout
Route::get('/logout',[AuthController::class,'logout']);