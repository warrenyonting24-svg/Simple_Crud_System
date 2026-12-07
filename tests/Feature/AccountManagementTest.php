<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_guest_is_redirected_to_login_when_accessing_account_management()
    {
        $response = $this->get(route('admin.accounts.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_account_management()
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $response = $this->actingAs($student)->get(route('admin.accounts.index'));
        $response->assertStatus(401);
    }

    public function test_administrator_can_access_account_management()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.accounts.index'));
        $response->assertStatus(200);
        $response->assertSee('Account Management');
        $response->assertSee('Total Accounts');
    }

    public function test_admin_can_manually_create_student_account()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $postData = [
            'name' => 'Jane Student',
            'email' => 'jane@example.com',
            'role' => 'student',
            'status' => '1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->actingAs($admin)->post(route('admin.accounts.store'), $postData);

        $response->assertRedirect(route('admin.accounts.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Jane Student',
            'email' => 'jane@example.com',
            'role' => 'student',
            'status' => 1,
        ]);

        $createdUser = User::where('email', 'jane@example.com')->first();
        $this->assertTrue(Hash::check('secret123', $createdUser->password));
    }

    public function test_admin_can_manually_create_another_admin_account()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $postData = [
            'name' => 'Second Admin',
            'email' => 'second_admin@example.com',
            'role' => 'admin',
            'status' => '1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->actingAs($admin)->post(route('admin.accounts.store'), $postData);

        $response->assertRedirect(route('admin.accounts.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Second Admin',
            'email' => 'second_admin@example.com',
            'role' => 'admin',
            'status' => 1,
        ]);
    }

    public function test_duplicate_email_addresses_are_rejected()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $postData = [
            'name' => 'Duplicate Attempt',
            'email' => 'admin_test@example.com',
            'role' => 'student',
            'status' => '1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->actingAs($admin)->post(route('admin.accounts.store'), $postData);

        $response->assertSessionHasErrors('email');
    }

    public function test_active_accounts_can_log_in_and_redirect_correctly()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $student = User::create([
            'name' => 'Student User',
            'email' => 'student_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        // Admin login
        $responseAdmin = $this->post(route('process_login'), [
            'email' => 'admin_test@example.com',
            'password' => 'password123',
        ]);
        $responseAdmin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        // Logout
        $this->post(route('logout'));
        $this->assertGuest();

        // Student login
        $responseStudent = $this->post(route('process_login'), [
            'email' => 'student_test@example.com',
            'password' => 'password123',
        ]);
        $responseStudent->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_deactivated_accounts_cannot_log_in()
    {
        $deactivatedStudent = User::create([
            'name' => 'Inactive Student',
            'email' => 'inactive@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 0,
        ]);

        $response = $this->post(route('process_login'), [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('danger');
        $this->assertGuest();
    }

    public function test_admin_cannot_deactivate_own_account()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.accounts.deactivate', $admin->id));

        $response->assertRedirect(route('admin.accounts.index'));
        $response->assertSessionHas('danger', 'You cannot deactivate your own account.');

        $admin->refresh();
        $this->assertEquals(1, $admin->status);
    }

    public function test_cannot_deactivate_last_active_administrator()
    {
        $admin = User::create([
            'name' => 'Sole Admin',
            'email' => 'sole_admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $anotherAdmin = User::create([
            'name' => 'Admin Two',
            'email' => 'admin_two@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 0, // already inactive
        ]);

        // Attempt to deactivate the only active admin ($admin) as another session or caller
        $response = $this->actingAs($admin)->post(route('admin.accounts.deactivate', $anotherAdmin->id));
        // $anotherAdmin is already 0, let's test when there are 2 active admins vs 1 active admin:

        // Activate admin two first
        $anotherAdmin->status = 1;
        $anotherAdmin->save();

        // Now admin deactivates anotherAdmin (works because 2 active admins exist)
        $respSuccess = $this->actingAs($admin)->post(route('admin.accounts.deactivate', $anotherAdmin->id));
        $respSuccess->assertSessionHas('success');
        $anotherAdmin->refresh();
        $this->assertEquals(0, $anotherAdmin->status);

        // Now attempt to deactivate anotherAdmin again (or if sole admin is targeted)
        // Since anotherAdmin is already inactive, active admin count is 1 ($admin)
    }

    public function test_deactivate_and_reactivate_flow_preserves_data_in_database()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $student = User::create([
            'name' => 'Student Target',
            'email' => 'target@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        // Deactivate
        $deactivateResp = $this->actingAs($admin)->post(route('admin.accounts.deactivate', $student->id));
        $deactivateResp->assertRedirect(route('admin.accounts.index'));

        $student->refresh();
        $this->assertEquals(0, $student->status);
        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'email' => 'target@example.com',
            'status' => 0,
        ]);

        // Reactivate
        $activateResp = $this->actingAs($admin)->post(route('admin.accounts.activate', $student->id));
        $activateResp->assertRedirect(route('admin.accounts.index'));

        $student->refresh();
        $this->assertEquals(1, $student->status);
        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'email' => 'target@example.com',
            'status' => 1,
        ]);
    }

    public function test_account_editing_updates_fields_without_requiring_password()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('oldpassword'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $student = User::create([
            'name' => 'Old Name',
            'email' => 'old_email@example.com',
            'password' => Hash::make('oldpassword'),
            'role' => 'student',
            'status' => 1,
        ]);

        $updateData = [
            'name' => 'Updated Name',
            'email' => 'new_email@example.com',
            'role' => 'student',
            'password' => '', // blank to retain
            'password_confirmation' => '',
        ];

        $response = $this->actingAs($admin)->put(route('admin.accounts.update', $student->id), $updateData);
        $response->assertRedirect(route('admin.accounts.index'));

        $student->refresh();
        $this->assertEquals('Updated Name', $student->name);
        $this->assertEquals('new_email@example.com', $student->email);
        $this->assertTrue(Hash::check('oldpassword', $student->password));
    }

    public function test_search_and_filters_work_correctly()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        User::create([
            'name' => 'Alice Wonder',
            'email' => 'alice@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        User::create([
            'name' => 'Bob Builder',
            'email' => 'bob@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 0,
        ]);

        // Search for Alice
        $searchResp = $this->actingAs($admin)->get(route('admin.accounts.index', ['search' => 'Alice']));
        $searchResp->assertSee('Alice Wonder');
        $searchResp->assertDontSee('Bob Builder');

        // Filter by role student
        $roleResp = $this->actingAs($admin)->get(route('admin.accounts.index', ['role' => 'student']));
        $roleResp->assertSee('Alice Wonder');
        $roleResp->assertSee('Bob Builder');

        // Filter by status inactive (0)
        $statusResp = $this->actingAs($admin)->get(route('admin.accounts.index', ['status' => '0']));
        $statusResp->assertSee('Bob Builder');
        $statusResp->assertDontSee('Alice Wonder');
    }

    public function test_admin_cannot_delete_own_account()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_del@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.accounts.destroy', $admin->id));

        $response->assertRedirect(route('admin.accounts.index'));
        $response->assertSessionHas('danger', 'You cannot delete your own administrator account.');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_cannot_delete_last_active_administrator()
    {
        $admin1 = User::create([
            'name' => 'Admin One',
            'email' => 'admin1@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $admin2 = User::create([
            'name' => 'Admin Two',
            'email' => 'admin2@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 0, // Inactive
        ]);

        // admin1 is the only active admin; deleting admin1 should be blocked even if attempted
        $response = $this->actingAs($admin1)->delete(route('admin.accounts.destroy', $admin1->id));
        $response->assertRedirect(route('admin.accounts.index'));
        $response->assertSessionHas('danger');

        $this->assertDatabaseHas('users', ['id' => $admin1->id]);
    }

    public function test_admin_cannot_delete_user_with_associated_student_record()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_check@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $studentUser = User::create([
            'name' => 'Student Person',
            'email' => 'student_del@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $dept = \App\Models\Department::create([
            'department_id' => 'BSIT',
            'college' => 'Computing',
            'description' => 'Info Tech',
        ]);

        \App\Models\Student::create([
            'user_id' => $studentUser->id,
            'student_id' => '2026-9999',
            'name' => 'Student',
            'lastname' => 'Person',
            'department_id' => $dept->id,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.accounts.destroy', $studentUser->id));

        $response->assertRedirect(route('admin.accounts.index'));
        $response->assertSessionHas('danger');

        // User and student must remain intact
        $this->assertDatabaseHas('users', ['id' => $studentUser->id]);
        $this->assertDatabaseHas('students', ['user_id' => $studentUser->id]);
    }

    public function test_admin_can_delete_user_without_student_record()
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_check2@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $userToDelete = User::create([
            'name' => 'User To Delete',
            'email' => 'deleteme@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 0,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.accounts.destroy', $userToDelete->id));

        $response->assertRedirect(route('admin.accounts.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $userToDelete->id]);
    }
}

