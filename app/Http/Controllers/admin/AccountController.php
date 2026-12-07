<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    /**
     * Display a listing of user accounts.
     */
    public function index(Request $request)
    {
        $totalAccounts = User::count();
        $activeAccounts = User::where('status', 1)->count();
        $inactiveAccounts = User::where('status', 0)->count();

        $query = User::query()->with('student');

        // Search by name or email
        if ($request->filled('search')) {
            $search = trim($request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role') && in_array($request->query('role'), ['admin', 'student'])) {
            $query->where('role', $request->query('role'));
        }

        // Filter by status (0 or 1)
        if ($request->filled('status') && in_array($request->query('status'), ['0', '1'])) {
            $query->where('status', (int) $request->query('status'));
        }

        $accounts = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.accounts.index', compact(
            'accounts',
            'totalAccounts',
            'activeAccounts',
            'inactiveAccounts'
        ));
    }

    /**
     * Show the form for creating a new user account.
     */
    public function create()
    {
        return view('admin.accounts.create');
    }

    /**
     * Store a newly created account in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'in:admin,student'],
            'status' => ['required', 'in:0,1'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => (int) $validated['status'],
        ]);

        return redirect()->route('admin.accounts.index')
            ->with('success', "Account for '{$validated['name']}' has been created successfully.");
    }

    /**
     * Show the form for editing the specified account.
     */
    public function edit(User $account)
    {
        return view('admin.accounts.edit', compact('account'));
    }

    /**
     * Update the specified account in storage.
     */
    public function update(Request $request, User $account)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $account->id],
            'role' => ['required', 'in:admin,student'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        // Prevent self role demotion from admin
        if ($account->id === Auth::id() && $validated['role'] !== 'admin') {
            return redirect()->back()
                ->withInput()
                ->with('danger', 'You cannot remove your own administrator role.');
        }

        // Prevent demoting the last active administrator
        if ($account->role === 'admin' && $validated['role'] !== 'admin') {
            $activeAdminCount = User::where('role', 'admin')->where('status', 1)->count();
            if ($activeAdminCount <= 1) {
                return redirect()->back()
                    ->withInput()
                    ->with('danger', 'Cannot change the role of the last active administrator.');
            }
        }

        $account->name = $validated['name'];
        $account->email = $validated['email'];
        $account->role = $validated['role'];

        if (!empty($validated['password'])) {
            $account->password = Hash::make($validated['password']);
        }

        $account->save();

        return redirect()->route('admin.accounts.index')
            ->with('success', "Account for '{$account->name}' updated successfully.");
    }

    /**
     * Activate the specified account.
     */
    public function activate(User $account)
    {
        $account->status = 1;
        $account->save();

        return redirect()->route('admin.accounts.index')
            ->with('success', "Account for '{$account->name}' has been activated successfully.");
    }

    /**
     * Deactivate the specified account.
     */
    public function deactivate(User $account)
    {
        // Protect logged-in admin from deactivating their own account
        if ($account->id === Auth::id()) {
            return redirect()->route('admin.accounts.index')
                ->with('danger', 'You cannot deactivate your own account.');
        }

        // Prevent deactivating the last active administrator
        if ($account->role === 'admin' && (int) $account->status === 1) {
            $activeAdminCount = User::where('role', 'admin')->where('status', 1)->count();
            if ($activeAdminCount <= 1) {
                return redirect()->route('admin.accounts.index')
                    ->with('danger', 'Cannot deactivate the last active administrator.');
            }
        }

        $account->status = 0;
        $account->save();

        return redirect()->route('admin.accounts.index')
            ->with('success', "Account for '{$account->name}' has been deactivated successfully.");
    }

    /**
     * Remove the specified user account from storage.
     */
    public function destroy(User $account)
    {
        // 1. Protect logged-in admin from deleting their own account
        if ($account->id === Auth::id()) {
            return redirect()->route('admin.accounts.index')
                ->with('danger', 'You cannot delete your own administrator account.');
        }

        // 2. Prevent deleting the last active administrator
        if ($account->role === 'admin' && (int) $account->status === 1) {
            $activeAdminCount = User::where('role', 'admin')->where('status', 1)->count();
            if ($activeAdminCount <= 1) {
                return redirect()->route('admin.accounts.index')
                    ->with('danger', 'Cannot delete the last active administrator.');
            }
        }

        // 3. Inspect student relationships before deleting to prevent silent data loss
        if ($account->student()->exists()) {
            $studentId = $account->student->student_id;
            return redirect()->route('admin.accounts.index')
                ->with('danger', "Cannot delete user '{$account->name}' because an associated student record (ID: {$studentId}) exists. Please manage or remove the student profile first to prevent accidental data loss.");
        }

        $name = $account->name;
        $account->delete();

        return redirect()->route('admin.accounts.index')
            ->with('success', "User account '{$name}' deleted successfully.");
    }
}

