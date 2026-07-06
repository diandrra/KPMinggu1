<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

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
            ->get();

        return view('employees', compact('employees'));
    }

    public function create()
    {
        return view('add-employee');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'  => 'required|string|max:255',
            'username'   => 'required|string|max:255|unique:employees,username',
            'email'      => 'required|email|max:255|unique:employees,email',
            'phone'      => 'nullable|string|max:20',
            'department' => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'join_date'  => 'required|date',
            'status'     => 'required|string|max:255',
            'password'   => 'required|string|confirmed',
        ]);

        Employee::create([
            'full_name'  => $validated['full_name'],
            'username'   => $validated['username'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'department' => $validated['department'],
            'position'   => $validated['position'],
            'join_date'  => $validated['join_date'],
            'status'     => $validated['status'],
            'password'   => Hash::make($validated['password']),
        ]);

        return redirect('/dashboard')->with('success', 'Employee added successfully.');
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'full_name'  => 'required|string|max:255',
            'username'   => 'required|string|max:255|unique:employees,username,' . $employee->id,
            'email'      => 'required|email|max:255|unique:employees,email,' . $employee->id,
            'phone'      => 'nullable|string|max:20',
            'department' => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'join_date'  => 'required|date',
            'status'     => 'required|string|max:255',
        ]);

        $employee->update($validated);

        return redirect()->back()->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->back()->with('success', 'Employee deleted successfully.');
    }
}