<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show the authenticated user's profile overview.
     */
    public function show()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->student) {
            $user->load('student.department');
        }

        $view = $user->isAdmin() ? 'profile.admin' : 'profile.student';

        return view($view, [
            'user' => $user,
            'student' => $user->student,
        ]);
    }

    /**
     * Show the dedicated Edit Profile form for the authenticated user.
     */
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->student) {
            $user->load('student.department');
        }

        $view = $user->isAdmin() ? 'profile.edit-admin' : 'profile.edit-student';
        $departments = $user->isStudent() ? Department::orderBy('department_id')->get() : collect();

        return view($view, [
            'user' => $user,
            'student' => $user->student,
            'departments' => $departments,
        ]);
    }

    /**
     * Update the authenticated user's own profile.
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $student = $user->student;
        $isStudentForm = $user->isStudent() && $student && $request->has('first_name');

        $rules = [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_profile_picture' => ['nullable', 'boolean'],
        ];

        if ($isStudentForm) {
            $rules['first_name'] = ['required', 'string', 'max:255'];
            $rules['middlename'] = ['nullable', 'string', 'max:255'];
            $rules['lastname'] = ['required', 'string', 'max:255'];
            $rules['student_id'] = ['required', 'string', 'max:255', 'unique:students,student_id,' . $student->id];
            $rules['department_id'] = ['required', 'exists:departments,id'];
        } else {
            $rules['name'] = ['required', 'string', 'max:255'];
        }

        // Require current password verification when a new password is submitted
        if ($request->filled('password')) {
            $rules['current_password'] = ['required', 'current_password'];
            $rules['password'] = ['required', 'string', 'min:6', 'confirmed'];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($request, $user, $student, $isStudentForm, $validated) {
            // Handle profile picture upload or removal
            if ($request->hasFile('profile_picture')) {
                if (!empty($user->profile_picture) && Storage::disk('public')->exists($user->profile_picture)) {
                    Storage::disk('public')->delete($user->profile_picture);
                }

                $user->profile_picture = $request->file('profile_picture')->store('profile-pictures', 'public');
            } elseif ($request->boolean('remove_profile_picture')) {
                if (!empty($user->profile_picture) && Storage::disk('public')->exists($user->profile_picture)) {
                    Storage::disk('public')->delete($user->profile_picture);
                }

                $user->profile_picture = null;
            }

            $user->email = trim($validated['email']);

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            if ($isStudentForm) {
                $firstName = trim($validated['first_name']);
                $middleName = isset($validated['middlename']) && trim($validated['middlename']) !== ''
                    ? trim($validated['middlename'])
                    : null;
                $lastName = trim($validated['lastname']);

                $user->name = $middleName
                    ? "{$firstName} {$middleName} {$lastName}"
                    : "{$firstName} {$lastName}";

                $student->name = $firstName;
                $student->middlename = $middleName;
                $student->lastname = $lastName;
                $student->student_id = trim($validated['student_id']);
                $student->department_id = $validated['department_id'];
                $student->save();
            } else {
                $user->name = trim($validated['name']);
            }

            // Strictly disallow updating role or status
            $user->save();
        });

        return redirect()->route('profile')
            ->with('success', 'Your profile has been updated successfully.');
    }
}
