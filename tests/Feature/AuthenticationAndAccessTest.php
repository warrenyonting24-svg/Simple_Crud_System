<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationAndAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('admin@example.com|127.0.0.1');
        RateLimiter::clear('student@example.com|127.0.0.1');
        RateLimiter::clear('test_throttle@example.com|127.0.0.1');
    }

    /**
     * Scenario 1: Admin logs in successfully and reaches /admin/dashboard.
     */
    public function test_admin_logs_in_successfully_and_reaches_admin_dashboard()
    {
        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin_auth@example.com',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $response = $this->post(route('process_login'), [
            'email' => 'admin_auth@example.com',
            'password' => 'AdminPass123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Scenario 2: Student logs in successfully and reaches /dashboard.
     */
    public function test_student_logs_in_successfully_and_reaches_student_dashboard()
    {
        $studentUser = User::create([
            'name' => 'Jane Student',
            'email' => 'student_auth@example.com',
            'password' => Hash::make('StudentPass123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $department = Department::create([
            'department_id' => 'BSIT',
            'college' => 'College of Computing',
            'description' => 'Information Technology',
        ]);

        Student::create([
            'user_id' => $studentUser->id,
            'student_id' => '2026-0001',
            'name' => 'Jane',
            'lastname' => 'Doe',
            'department_id' => $department->id,
        ]);

        $response = $this->post(route('process_login'), [
            'email' => 'student_auth@example.com',
            'password' => 'StudentPass123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($studentUser);
    }

    /**
     * Scenario 3: Incorrect credentials are rejected.
     */
    public function test_incorrect_credentials_are_rejected()
    {
        User::create([
            'name' => 'Valid User',
            'email' => 'valid@example.com',
            'password' => Hash::make('correct_password'),
            'role' => 'student',
            'status' => 1,
        ]);

        $response = $this->post(route('process_login'), [
            'email' => 'valid@example.com',
            'password' => 'wrong_password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('danger', 'Invalid username or password.');
        $this->assertGuest();
    }

    /**
     * Scenario 4: Inactive accounts cannot log in.
     */
    public function test_inactive_accounts_cannot_log_in()
    {
        User::create([
            'name' => 'Inactive User',
            'email' => 'inactive_user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 0,
        ]);

        $response = $this->post(route('process_login'), [
            'email' => 'inactive_user@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('danger', 'Your account has been deactivated. Please contact an administrator.');
        $this->assertGuest();
    }

    /**
     * Scenario 5: Admin cannot access the student dashboard (redirected to /admin/dashboard).
     */
    public function test_admin_cannot_access_student_dashboard_and_is_redirected_to_admin_dashboard()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_dash_check@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Scenario 6: Student cannot access admin dashboard.
     */
    public function test_student_cannot_access_admin_dashboard()
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student_check@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $response = $this->actingAs($student)->get(route('admin.dashboard'));

        $response->assertStatus(401);
    }

    /**
     * Scenario 7: Student cannot access account management.
     */
    public function test_student_cannot_access_account_management()
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student_check2@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $response = $this->actingAs($student)->get(route('admin.accounts.index'));

        $response->assertStatus(401);
    }

    /**
     * Scenario 8: Guest cannot access protected pages.
     */
    public function test_guest_cannot_access_protected_pages()
    {
        // Protected student dashboard
        $responseStudent = $this->get(route('dashboard'));
        $responseStudent->assertRedirect(route('login'));

        // Protected admin dashboard
        $responseAdmin = $this->get(route('admin.dashboard'));
        $responseAdmin->assertRedirect(route('login'));

        // Protected account management
        $responseAccounts = $this->get(route('admin.accounts.index'));
        $responseAccounts->assertRedirect(route('login'));
    }

    /**
     * Scenario 9: Deactivated users with an existing session cannot continue accessing protected pages.
     */
    public function test_deactivated_student_with_active_session_is_logged_out_upon_accessing_dashboard()
    {
        $student = User::create([
            'name' => 'Active Initially',
            'email' => 'student_active_session@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        // Student has an active session
        $this->actingAs($student);

        // Administrator deactivates the student in the database
        $student->status = 0;
        $student->save();

        // Student attempts to access their dashboard
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('danger', 'Your account has been deactivated. Please contact an administrator.');
        $this->assertGuest();
    }

    /**
     * Scenario 9 (Admin): Deactivated admin with active session is logged out upon accessing admin routes.
     */
    public function test_deactivated_admin_with_active_session_is_logged_out_upon_accessing_admin_routes()
    {
        $admin = User::create([
            'name' => 'Active Admin Initially',
            'email' => 'admin_active_session@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        // Admin has an active session
        $this->actingAs($admin);

        // Account is deactivated
        $admin->status = 0;
        $admin->save();

        // Admin attempts to access admin dashboard
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('danger', 'Your account has been deactivated. Please contact an administrator.');
        $this->assertGuest();
    }

    /**
     * Scenario 10: Logout works for both roles.
     */
    public function test_logout_works_for_both_admin_and_student()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'logout_admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $responseAdmin = $this->actingAs($admin)->post(route('logout'));
        $responseAdmin->assertRedirect(route('login'));
        $responseAdmin->assertSessionHas('success', 'You have been logged out successfully.');
        $this->assertGuest();

        $student = User::create([
            'name' => 'Student User',
            'email' => 'logout_student@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $responseStudent = $this->actingAs($student)->post(route('logout'));
        $responseStudent->assertRedirect(route('login'));
        $responseStudent->assertSessionHas('success', 'You have been logged out successfully.');
        $this->assertGuest();
    }

    /**
     * Scenario 11: Login rate limiting works after repeated failed attempts.
     */
    public function test_login_rate_limiting_throttles_after_five_failed_attempts()
    {
        $email = 'throttle_target@example.com';

        // 5 consecutive failed login attempts
        for ($i = 1; $i <= 5; $i++) {
            $resp = $this->post(route('process_login'), [
                'email' => $email,
                'password' => 'wrong_attempt_' . $i,
            ]);
            $resp->assertSessionHas('danger', 'Invalid username or password.');
        }

        // 6th attempt should be blocked by rate limiter
        $responseSixth = $this->post(route('process_login'), [
            'email' => $email,
            'password' => 'any_password',
        ]);

        $responseSixth->assertRedirect();
        $responseSixth->assertSessionHas('danger');

        $flashMessage = session('danger');
        $this->assertStringContainsString('Too many login attempts', $flashMessage);
    }

    /**
     * Verify login form structure: Only email, password, remember me, and login button.
     * No role selector or extra fields.
     */
    public function test_login_form_contains_only_email_password_and_login_button()
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertDontSee('name="remember"', false);
        $response->assertSee('type="submit"', false);
        $response->assertSee('Login');

        // Must NOT contain role selector or registration inputs
        $response->assertDontSee('name="role"', false);
        $response->assertDontSee('select role', false);
        $response->assertDontSee('Forgot my password');
    }
}
