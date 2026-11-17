<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DepartmentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $studentUser;
    private Department $deptIT;
    private Department $deptCS;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Seed Administrator
        $this->admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin_dept@example.com',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        // 2. Seed Student User
        $this->studentUser = User::create([
            'name' => 'Student User',
            'email' => 'student_dept@example.com',
            'password' => Hash::make('StudentPass123'),
            'role' => 'student',
            'status' => 1,
        ]);

        // 3. Seed Departments using existing table columns
        $this->deptIT = Department::create([
            'department_id' => 'BSIT',
            'college' => 'College of Information and Computing Studies',
            'description' => 'Bachelor of Science in Information Technology',
        ]);

        $this->deptCS = Department::create([
            'department_id' => 'BSCS',
            'college' => 'College of Information and Computing Studies',
            'description' => 'Bachelor of Science in Computer Science',
        ]);
    }

    /**
     * Test 1: Admin can access Department Management page.
     */
    public function test_admin_can_access_department_management_page()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.departments.index'));

        $response->assertStatus(200);
        $response->assertSee('Department Management');
        $response->assertSee('BSIT');
        $response->assertSee('BSCS');
        $response->assertSee('College of Information and Computing Studies');
    }

    /**
     * Test 2: Guests and students cannot access Department Management.
     */
    public function test_non_admin_and_guests_cannot_access_department_management()
    {
        // Guests redirected to login
        $this->get(route('admin.departments.index'))->assertRedirect(route('login'));

        // Students receive 401 Unauthorized
        $this->actingAs($this->studentUser)->get(route('admin.departments.index'))->assertStatus(401);
    }

    /**
     * Test 3: Admin can create a new department.
     */
    public function test_admin_can_create_department_with_validation()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.departments.store'), [
            'department_id' => 'BSEMC',
            'college' => 'College of Arts and Sciences',
            'description' => 'Bachelor of Science in Entertainment and Multimedia Computing',
        ]);

        $response->assertRedirect(route('admin.departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'department_id' => 'BSEMC',
            'college' => 'College of Arts and Sciences',
            'description' => 'Bachelor of Science in Entertainment and Multimedia Computing',
        ]);
    }

    /**
     * Test 4: Creating a department enforces uniqueness on department_id.
     */
    public function test_department_id_uniqueness_is_enforced()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.departments.store'), [
            'department_id' => 'BSIT', // Already exists
            'college' => 'Another College',
            'description' => 'Duplicate code',
        ]);

        $response->assertSessionHasErrors(['department_id']);
    }

    /**
     * Test 5: Admin can search and filter departments.
     */
    public function test_admin_can_search_departments()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.departments.index', [
            'search' => 'BSIT',
        ]));

        $response->assertStatus(200);
        $response->assertSee('BSIT');
        $response->assertDontSee('BSCS');
    }

    /**
     * Test 6: Admin can edit an existing department.
     */
    public function test_admin_can_edit_department()
    {
        $response = $this->actingAs($this->admin)->put(route('admin.departments.update', $this->deptIT), [
            'department_id' => 'BSIT',
            'college' => 'College of Engineering and Technology',
            'description' => 'BS in Information Technology (Updated)',
        ]);

        $response->assertRedirect(route('admin.departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'id' => $this->deptIT->id,
            'college' => 'College of Engineering and Technology',
            'description' => 'BS in Information Technology (Updated)',
        ]);
    }

    /**
     * Test 7: Department cannot be deleted if assigned to existing students.
     */
    public function test_department_cannot_be_deleted_if_it_has_students()
    {
        Student::create([
            'user_id' => $this->studentUser->id,
            'student_id' => '2026-7777',
            'name' => 'Alice',
            'lastname' => 'Wonderland',
            'department_id' => $this->deptIT->id,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.departments.destroy', $this->deptIT));

        $response->assertRedirect(route('admin.departments.index'));
        $response->assertSessionHas('danger');

        // Department must still exist in the database
        $this->assertDatabaseHas('departments', ['id' => $this->deptIT->id]);
    }

    /**
     * Test 8: Department can be deleted if no students are assigned.
     */
    public function test_department_can_be_deleted_when_no_students_assigned()
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.departments.destroy', $this->deptCS));

        $response->assertRedirect(route('admin.departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('departments', ['id' => $this->deptCS->id]);
    }

    /**
     * Test 9: Student registration form shows departments and does not include colleges.
     */
    public function test_student_registration_form_shows_departments()
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('BSIT - College of Information and Computing Studies');
        $response->assertSee('name="department_id"', false);
        $response->assertDontSee('name="college_id"', false);
    }

    /**
     * Test 10: Student registration saves department assignment correctly.
     */
    public function test_student_registration_saves_department_assignment()
    {
        $response = $this->post(route('process_register'), [
            'name' => 'Michael',
            'middlename' => 'Angelo',
            'lastname' => 'Reyes',
            'student_id' => '2026-3333',
            'department_id' => $this->deptIT->id,
            'email' => 'michael@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $user = User::where('email', 'michael@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('student', $user->role);

        $student = $user->student;
        $this->assertNotNull($student);
        $this->assertEquals('2026-3333', $student->student_id);
        $this->assertEquals($this->deptIT->id, $student->department_id);
        $this->assertEquals('BSIT', $student->department->department_id);
    }

    /**
     * Test 11: Student registration fails with non-existent department.
     */
    public function test_student_registration_validates_department()
    {
        $response = $this->post(route('process_register'), [
            'name' => 'Invalid',
            'lastname' => 'Dept',
            'student_id' => '2026-0000',
            'department_id' => 99999, // Non-existent
            'email' => 'invalid_dept@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertSessionHasErrors(['department_id']);
    }
}
