<?php

namespace App\Http\Controllers\authentication;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Show the student registration form.
     */
    public function index()
    {
        $departments = Department::orderBy('department_id')->get();

        return view('authentication.register', compact('departments'));
    }

    /**
     * Handle an incoming student registration request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'student_id' => ['required', 'string', 'max:255', 'unique:students,student_id'],
            'department_id' => ['required', 'exists:departments,id'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Construct full name for user account
        $fullName = !empty($validated['middlename'])
            ? "{$validated['name']} {$validated['middlename']} {$validated['lastname']}"
            : "{$validated['name']} {$validated['lastname']}";

        // Execute inside database transaction to guarantee atomic creation
        DB::transaction(function () use ($validated, $fullName) {
            $user = User::create([
                'name' => $fullName,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'student', // Automatically assign student role; never trust form input
                'status' => 1,
            ]);

            Student::create([
                'user_id' => $user->id,
                'student_id' => $validated['student_id'],
                'name' => $validated['name'],
                'middlename' => $validated['middlename'] ?? null,
                'lastname' => $validated['lastname'],
                'department_id' => $validated['department_id'],
            ]);
        });

        return redirect()->route('login')
            ->with('success', 'Registration successful! You may now log in with your credentials.');
    }
}
