<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::create([
            'department_id' => 'BSIT',
            'college' => 'College of Computing Studies',
            'description' => 'Information Technology',
        ]);
    }

    /**
     * Scenario 1: Student can open the registration page and see dynamic departments.
     */
    public function test_student_can_open_registration_page_and_see_departments()
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Student Registration');
        $response->assertSee('BSIT - College of Computing Studies');
        $response->assertSee('name="name"', false);
        $response->assertSee('name="middlename"', false);
        $response->assertSee('name="lastname"', false);
        $response->assertSee('name="student_id"', false);
        $response->assertSee('name="department_id"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    /**
     * Scenario 2, 3, 4, 5, 9: Student can register successfully, records are created in both
     * users and students tables, department is linked, and password is encrypted.
     */
    public function test_student_can_register_successfully()
    {
        $registrationData = [
            'name' => 'Carlos',
            'middlename' => 'Alvarez',
            'lastname' => 'Mendoza',
            'student_id' => '2026-8888',
            'department_id' => $this->department->id,
            'email' => 'carlos@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->post(route('process_register'), $registrationData);

        // Redirects to login with success flash message
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success', 'Registration successful! You may now log in with your credentials.');

        // User account saved in users table
        $this->assertDatabaseHas('users', [
            'name' => 'Carlos Alvarez Mendoza',
            'email' => 'carlos@example.com',
            'role' => 'student',
            'status' => 1,
        ]);

        $createdUser = User::where('email', 'carlos@example.com')->first();
        $this->assertNotNull($createdUser);
        $this->assertTrue(Hash::check('secret123', $createdUser->password));

        // Student profile saved in students table
        $this->assertDatabaseHas('students', [
            'user_id' => $createdUser->id,
            'student_id' => '2026-8888',
            'name' => 'Carlos',
            'middlename' => 'Alvarez',
            'lastname' => 'Mendoza',
            'department_id' => $this->department->id,
        ]);

        // Relationship assertions
        $this->assertNotNull($createdUser->student);
        $this->assertEquals('2026-8888', $createdUser->student->student_id);
        $this->assertEquals($this->department->id, $createdUser->student->department->id);
    }

    /**
     * Scenario 6: Duplicate email is rejected.
     */
    public function test_duplicate_email_is_rejected()
    {
        User::create([
            'name' => 'Existing Person',
            'email' => 'existing@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $postData = [
            'name' => 'New',
            'lastname' => 'User',
            'student_id' => 'STU-NEW-1',
            'department_id' => $this->department->id,
            'email' => 'existing@example.com', // Duplicate
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->post(route('process_register'), $postData);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('students', [
            'student_id' => 'STU-NEW-1',
        ]);
    }

    /**
     * Scenario 7: Duplicate Student ID is rejected.
     */
    public function test_duplicate_student_id_is_rejected()
    {
        $existingUser = User::create([
            'name' => 'Existing Student',
            'email' => 'student1@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        Student::create([
            'user_id' => $existingUser->id,
            'student_id' => 'ID-EXISTING-123',
            'name' => 'Existing',
            'lastname' => 'Student',
            'department_id' => $this->department->id,
        ]);

        $postData = [
            'name' => 'Another',
            'lastname' => 'Person',
            'student_id' => 'ID-EXISTING-123', // Duplicate student ID
            'department_id' => $this->department->id,
            'email' => 'new_student@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->post(route('process_register'), $postData);

        $response->assertSessionHasErrors('student_id');
        $this->assertDatabaseMissing('users', [
            'email' => 'new_student@example.com',
        ]);
    }

    /**
     * Scenario 8: Password confirmation mismatch is rejected.
     */
    public function test_password_confirmation_must_match()
    {
        $postData = [
            'name' => 'Test',
            'lastname' => 'User',
            'student_id' => 'STU-001',
            'department_id' => $this->department->id,
            'email' => 'mismatch@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different_password',
        ];

        $response = $this->post(route('process_register'), $postData);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', [
            'email' => 'mismatch@example.com',
        ]);
    }

    /**
     * Scenario 10 & 11: Newly registered student can log in and reaches /dashboard.
     */
    public function test_newly_registered_student_can_log_in_and_reaches_dashboard()
    {
        // 1. Register
        $this->post(route('process_register'), [
            'name' => 'Elena',
            'middlename' => 'R.',
            'lastname' => 'Reyes',
            'student_id' => '2026-7777',
            'department_id' => $this->department->id,
            'email' => 'elena@example.com',
            'password' => 'mysecretpass',
            'password_confirmation' => 'mysecretpass',
        ]);

        // 2. Log in
        $loginResponse = $this->post(route('process_login'), [
            'email' => 'elena@example.com',
            'password' => 'mysecretpass',
        ]);

        $loginResponse->assertRedirect(route('dashboard'));

        // 3. Visit dashboard
        $user = User::where('email', 'elena@example.com')->first();
        $this->assertAuthenticatedAs($user);

        $dashboardResponse = $this->actingAs($user)->get(route('dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Elena');
        $dashboardResponse->assertSee('Reyes');
        $dashboardResponse->assertSee('2026-7777');
        $dashboardResponse->assertSee('BSIT');
    }

    /**
     * Scenario 12: Student cannot register an administrator account even if role is submitted.
     */
    public function test_student_cannot_register_as_administrator()
    {
        $postData = [
            'name' => 'Hacker',
            'lastname' => 'Attempt',
            'student_id' => 'HACK-001',
            'department_id' => $this->department->id,
            'email' => 'hacker@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin', // Malicious attempt to self-elevate
        ];

        $response = $this->post(route('process_register'), $postData);
        $response->assertRedirect(route('login'));

        $user = User::where('email', 'hacker@example.com')->first();
        $this->assertNotNull($user);
        // Must remain student!
        $this->assertEquals('student', $user->role);
    }

    /**
     * Scenario 13: Existing admin login and account management still work.
     */
    public function test_existing_admin_login_and_account_management_still_work()
    {
        $admin = User::create([
            'name' => 'Main Admin',
            'email' => 'main_admin@example.com',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $loginResponse = $this->post(route('process_login'), [
            'email' => 'main_admin@example.com',
            'password' => 'AdminPass123',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));

        $mgmtResponse = $this->actingAs($admin)->get(route('admin.accounts.index'));
        $mgmtResponse->assertStatus(200);
        $mgmtResponse->assertSee('Account Management');
    }
}
