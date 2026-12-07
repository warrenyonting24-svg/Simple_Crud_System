<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $student;
    private Department $department;
    private Department $department2;
    private Student $studentProfile;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $this->student = User::create([
            'name' => 'Maria Clara',
            'email' => 'maria@example.com',
            'password' => Hash::make('StudentPass123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $this->department = Department::create([
            'department_id' => 'BSIT',
            'college' => 'College of Computing',
            'description' => 'Information Technology',
        ]);

        $this->department2 = Department::create([
            'department_id' => 'BSCS',
            'college' => 'College of Computing',
            'description' => 'Computer Science',
        ]);

        $this->studentProfile = Student::create([
            'user_id' => $this->student->id,
            'student_id' => '2026-1234',
            'name' => 'Maria',
            'lastname' => 'Clara',
            'department_id' => $this->department->id,
        ]);
    }

    /**
     * Test 1: Guests cannot access profile view or edit pages.
     */
    public function test_guest_cannot_access_profile()
    {
        $this->get(route('profile'))->assertRedirect(route('login'));
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    /**
     * Test 2: Admin can view own profile and open edit profile page.
     */
    public function test_admin_can_view_own_profile()
    {
        $response = $this->actingAs($this->admin)->get(route('profile'));

        $response->assertStatus(200);
        $response->assertSee('My Profile');
        $response->assertSee('Administrator');
        $response->assertSee('admin@example.com');
        $response->assertSee('Admin');
        $response->assertSee(route('profile.edit'));

        $editResponse = $this->actingAs($this->admin)->get(route('profile.edit'));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Edit Profile');
        $editResponse->assertSee('name="name"', false);
        $editResponse->assertSee('name="email"', false);
    }

    /**
     * Test 3: Admin can update own profile name and email.
     */
    public function test_admin_can_update_own_profile()
    {
        $response = $this->actingAs($this->admin)->put(route('profile.update'), [
            'name' => 'Head Administrator',
            'email' => 'head.admin@example.com',
        ]);

        $response->assertRedirect(route('profile'));
        $response->assertSessionHas('success', 'Your profile has been updated successfully.');

        $this->admin->refresh();
        $this->assertEquals('Head Administrator', $this->admin->name);
        $this->assertEquals('head.admin@example.com', $this->admin->email);
    }

    /**
     * Test 4: Student can view own profile and open edit profile page.
     */
    public function test_student_can_view_own_profile()
    {
        $response = $this->actingAs($this->student)->get(route('profile'));

        $response->assertStatus(200);
        $response->assertSee('My Profile');
        $response->assertSee('Maria Clara');
        $response->assertSee('maria@example.com');
        $response->assertSee('2026-1234');
        $response->assertSee('BSIT');
        $response->assertSee('College of Computing');
        $response->assertSee(route('dashboard'));
        $response->assertSee(route('profile'));
        $response->assertSee(route('profile.edit'));
        $response->assertSee(route('logout'));

        $editResponse = $this->actingAs($this->student)->get(route('profile.edit'));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Edit Profile');
        $editResponse->assertSee('name="first_name"', false);
        $editResponse->assertSee('name="middlename"', false);
        $editResponse->assertSee('name="lastname"', false);
        $editResponse->assertSee('name="student_id"', false);
        $editResponse->assertSee('name="department_id"', false);
    }

    /**
     * Test 5: Student can update full profile and synchronize users and students tables.
     */
    public function test_student_can_update_own_profile_with_user_and_student_sync()
    {
        $response = $this->actingAs($this->student)->put(route('profile.update'), [
            'first_name' => 'Maria',
            'middlename' => 'Santos',
            'lastname' => 'Dela Cruz',
            'student_id' => '2026-5678',
            'department_id' => $this->department2->id,
            'email' => 'maria.delacruz@example.com',
        ]);

        $response->assertRedirect(route('profile'));
        $response->assertSessionHas('success', 'Your profile has been updated successfully.');

        $this->student->refresh();
        $this->studentProfile->refresh();

        // User table synchronized
        $this->assertEquals('Maria Santos Dela Cruz', $this->student->name);
        $this->assertEquals('maria.delacruz@example.com', $this->student->email);

        // Student table synchronized
        $this->assertEquals('Maria', $this->studentProfile->name);
        $this->assertEquals('Santos', $this->studentProfile->middlename);
        $this->assertEquals('Dela Cruz', $this->studentProfile->lastname);
        $this->assertEquals('2026-5678', $this->studentProfile->student_id);
        $this->assertEquals($this->department2->id, $this->studentProfile->department_id);
    }

    /**
     * Test 6: Duplicate email address is rejected.
     */
    public function test_duplicate_email_address_is_rejected()
    {
        $response = $this->actingAs($this->student)->put(route('profile.update'), [
            'first_name' => 'Maria',
            'lastname' => 'Clara',
            'student_id' => '2026-1234',
            'department_id' => $this->department->id,
            'email' => 'admin@example.com', // Already used by admin
        ]);

        $response->assertSessionHasErrors(['email']);

        $this->student->refresh();
        $this->assertEquals('maria@example.com', $this->student->email);
    }

    /**
     * Test 7: Duplicate Student ID is rejected.
     */
    public function test_duplicate_student_id_is_rejected()
    {
        $otherUser = User::create([
            'name' => 'Other Student',
            'email' => 'other@example.com',
            'password' => Hash::make('StudentPass123'),
            'role' => 'student',
            'status' => 1,
        ]);

        Student::create([
            'user_id' => $otherUser->id,
            'student_id' => '2026-9999',
            'name' => 'Other',
            'lastname' => 'Student',
            'department_id' => $this->department->id,
        ]);

        $response = $this->actingAs($this->student)->put(route('profile.update'), [
            'first_name' => 'Maria',
            'lastname' => 'Clara',
            'student_id' => '2026-9999', // Already taken
            'department_id' => $this->department->id,
            'email' => 'maria@example.com',
        ]);

        $response->assertSessionHasErrors(['student_id']);

        $this->studentProfile->refresh();
        $this->assertEquals('2026-1234', $this->studentProfile->student_id);
    }

    /**
     * Test 8: Invalid department selection is rejected.
     */
    public function test_invalid_department_is_rejected()
    {
        $response = $this->actingAs($this->student)->put(route('profile.update'), [
            'first_name' => 'Maria',
            'lastname' => 'Clara',
            'student_id' => '2026-1234',
            'department_id' => 99999,
            'email' => 'maria@example.com',
        ]);

        $response->assertSessionHasErrors(['department_id']);
    }

    /**
     * Test 9: User can change password with valid current password.
     */
    public function test_user_can_change_password_with_valid_current_password()
    {
        $response = $this->actingAs($this->student)->put(route('profile.update'), [
            'first_name' => 'Maria',
            'lastname' => 'Clara',
            'student_id' => '2026-1234',
            'department_id' => $this->department->id,
            'email' => 'maria@example.com',
            'current_password' => 'StudentPass123',
            'password' => 'NewSecret456',
            'password_confirmation' => 'NewSecret456',
        ]);

        $response->assertRedirect(route('profile'));
        $response->assertSessionHas('success');

        $this->student->refresh();
        $this->assertTrue(Hash::check('NewSecret456', $this->student->password));
    }

    /**
     * Test 10: Password change fails when current password is wrong.
     */
    public function test_password_change_fails_with_wrong_current_password()
    {
        $response = $this->actingAs($this->student)->put(route('profile.update'), [
            'first_name' => 'Maria',
            'lastname' => 'Clara',
            'student_id' => '2026-1234',
            'department_id' => $this->department->id,
            'email' => 'maria@example.com',
            'current_password' => 'WrongPassword',
            'password' => 'NewSecret456',
            'password_confirmation' => 'NewSecret456',
        ]);

        $response->assertSessionHasErrors(['current_password']);

        $this->student->refresh();
        $this->assertTrue(Hash::check('StudentPass123', $this->student->password));
    }

    /**
     * Test 11: User cannot change their own role or status via profile update.
     */
    public function test_user_cannot_change_role_or_status_via_profile()
    {
        $response = $this->actingAs($this->student)->put(route('profile.update'), [
            'first_name' => 'Maria',
            'lastname' => 'Clara',
            'student_id' => '2026-1234',
            'department_id' => $this->department->id,
            'email' => 'maria@example.com',
            'role' => 'admin', // Attempted escalation
            'status' => 0,     // Attempted status modification
        ]);

        $response->assertRedirect(route('profile'));

        $this->student->refresh();
        $this->assertEquals('student', $this->student->role);
        $this->assertEquals(1, (int) $this->student->status);
    }

    /**
     * Test 12: Student cannot update another user's profile.
     */
    public function test_student_cannot_update_another_user_profile()
    {
        $this->actingAs($this->student)->put(route('profile.update'), [
            'first_name' => 'Hacked',
            'lastname' => 'Admin',
            'student_id' => '2026-1234',
            'department_id' => $this->department->id,
            'email' => 'hacked@example.com',
        ]);

        $this->admin->refresh();
        $this->assertEquals('Administrator', $this->admin->name);
        $this->assertEquals('admin@example.com', $this->admin->email);
    }

    /**
     * Test 13: User can upload and remove profile picture, and unsafe files are rejected.
     */
    public function test_user_can_upload_and_remove_profile_picture_and_unsafe_files_are_rejected()
    {
        Storage::fake('public');

        // 1. Reject unsafe non-image file
        $unsafeFile = UploadedFile::fake()->create('malicious.php', 100, 'application/x-php');
        $badResponse = $this->actingAs($this->admin)->put(route('profile.update'), [
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'profile_picture' => $unsafeFile,
        ]);
        $badResponse->assertSessionHasErrors(['profile_picture']);

        // 2. Upload valid image
        $avatar = UploadedFile::fake()->image('avatar.png', 200, 200);
        $uploadResponse = $this->actingAs($this->admin)->put(route('profile.update'), [
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'profile_picture' => $avatar,
        ]);
        $uploadResponse->assertRedirect(route('profile'));

        $this->admin->refresh();
        $this->assertNotNull($this->admin->profile_picture);
        Storage::disk('public')->assertExists($this->admin->profile_picture);

        $savedPath = $this->admin->profile_picture;

        // 3. Remove profile picture
        $removeResponse = $this->actingAs($this->admin)->put(route('profile.update'), [
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'remove_profile_picture' => '1',
        ]);
        $removeResponse->assertRedirect(route('profile'));

        $this->admin->refresh();
        $this->assertNull($this->admin->profile_picture);
        Storage::disk('public')->assertMissing($savedPath);
    }
}
