<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard with their profile and department info.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Retrieve the authenticated user's student profile along with the department
        $student = $user->student()->with('department')->first();

        return view('student.dashboard', compact('user', 'student'));
    }
}
