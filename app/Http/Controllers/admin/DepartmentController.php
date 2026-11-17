<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Student;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index(Request $request)
    {
        $totalDepartments = Department::count();
        $totalStudents = Student::count();

        $query = Department::query()->withCount('students');

        // Search by department_id, college, or description
        if ($request->filled('search')) {
            $search = trim($request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('department_id', 'like', "%{$search}%")
                  ->orWhere('college', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $departments = $query->orderBy('department_id')->paginate(10)->withQueryString();

        return view('admin.departments.index', compact(
            'departments',
            'totalDepartments',
            'totalStudents'
        ));
    }

    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        return view('admin.departments.create');
    }

    /**
     * Store a newly created department in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'string', 'max:50', 'unique:departments,department_id'],
            'college' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $department = Department::create([
            'department_id' => strtoupper(trim($validated['department_id'])),
            'college' => trim($validated['college']),
            'description' => trim($validated['description']),
        ]);

        return redirect()->route('admin.departments.index')
            ->with('success', "Department '{$department->department_id}' created successfully.");
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    /**
     * Update the specified department in storage.
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'string', 'max:50', 'unique:departments,department_id,' . $department->id],
            'college' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $department->update([
            'department_id' => strtoupper(trim($validated['department_id'])),
            'college' => trim($validated['college']),
            'description' => trim($validated['description']),
        ]);

        return redirect()->route('admin.departments.index')
            ->with('success', "Department '{$department->department_id}' updated successfully.");
    }

    /**
     * Remove the specified department from storage.
     */
    public function destroy(Department $department)
    {
        $studentCount = $department->students()->count();

        if ($studentCount > 0) {
            return redirect()->route('admin.departments.index')
                ->with('danger', "Cannot delete department '{$department->department_id}' because it still has {$studentCount} enrolled student(s).");
        }

        $code = $department->department_id;
        $department->delete();

        return redirect()->route('admin.departments.index')
            ->with('success', "Department '{$code}' deleted successfully.");
    }
}
