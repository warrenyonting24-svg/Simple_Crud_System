<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentDepartmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_department_can_be_created_with_required_fields()
    {
        $department = Department::create([
            'department_id' => 'BSCS',
            'college' => 'College of Computer Studies',
            'description' => 'Bachelor of Science in Computer Science',
        ]);

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'department_id' => 'BSCS',
            'college' => 'College of Computer Studies',
        ]);
    }

    public function test_department_code_must_be_unique()
    {
        Department::create([
            'department_id' => 'BSIT',
            'college' => 'College of Computing',
            'description' => 'Information Technology',
        ]);

        $this->expectException(QueryException::class);

        Department::create([
            'department_id' => 'BSIT',
            'college' => 'Another College',
            'description' => 'Duplicate code attempt',
        ]);
    }

    public function test_student_belongs_to_user_and_department()
    {
        $user = User::create([
            'name' => 'Alice Student',
            'email' => 'alice@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $department = Department::create([
            'department_id' => 'BSIS',
            'college' => 'College of Information Systems',
            'description' => 'Information Systems',
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'student_id' => 'STU-2026-001',
            'name' => 'Alice',
            'lastname' => 'Smith',
            'middlename' => 'Marie',
            'department_id' => $department->id,
        ]);

        // Test Student -> User relationship
        $this->assertInstanceOf(User::class, $student->user);
        $this->assertEquals($user->id, $student->user->id);

        // Test Student -> Department relationship
        $this->assertInstanceOf(Department::class, $student->department);
        $this->assertEquals($department->id, $student->department->id);

        // Test User -> Student relationship
        $this->assertInstanceOf(Student::class, $user->student);
        $this->assertEquals($student->id, $user->student->id);

        // Test Department -> Students relationship
        $this->assertTrue($department->students->contains($student));
    }

    public function test_user_cannot_have_more_than_one_student_profile()
    {
        $user = User::create([
            'name' => 'Single Profile User',
            'email' => 'single@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $department = Department::create([
            'department_id' => 'ENG',
            'college' => 'College of Engineering',
            'description' => 'Civil Engineering',
        ]);

        Student::create([
            'user_id' => $user->id,
            'student_id' => 'ENG-001',
            'name' => 'John',
            'lastname' => 'Doe',
            'department_id' => $department->id,
        ]);

        // Attempting to create a second student profile for the same user must fail
        $this->expectException(QueryException::class);

        Student::create([
            'user_id' => $user->id,
            'student_id' => 'ENG-002',
            'name' => 'Duplicate',
            'lastname' => 'Profile',
            'department_id' => $department->id,
        ]);
    }

    public function test_student_id_must_be_unique()
    {
        $user1 = User::create([
            'name' => 'User One',
            'email' => 'user1@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $user2 = User::create([
            'name' => 'User Two',
            'email' => 'user2@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $department = Department::create([
            'department_id' => 'CAS',
            'college' => 'College of Arts and Sciences',
            'description' => 'General Sciences',
        ]);

        Student::create([
            'user_id' => $user1->id,
            'student_id' => 'ID-UNIQUE-100',
            'name' => 'First',
            'lastname' => 'Person',
            'department_id' => $department->id,
        ]);

        $this->expectException(QueryException::class);

        // Attempting to use duplicate student_id
        Student::create([
            'user_id' => $user2->id,
            'student_id' => 'ID-UNIQUE-100',
            'name' => 'Second',
            'lastname' => 'Person',
            'department_id' => $department->id,
        ]);
    }

    public function test_department_can_have_multiple_students()
    {
        $department = Department::create([
            'department_id' => 'CBA',
            'college' => 'College of Business Administration',
            'description' => 'Business Administration',
        ]);

        $userA = User::create([
            'name' => 'Student A',
            'email' => 'a@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $userB = User::create([
            'name' => 'Student B',
            'email' => 'b@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $studentA = Student::create([
            'user_id' => $userA->id,
            'student_id' => 'CBA-001',
            'name' => 'Student',
            'lastname' => 'A',
            'department_id' => $department->id,
        ]);

        $studentB = Student::create([
            'user_id' => $userB->id,
            'student_id' => 'CBA-002',
            'name' => 'Student',
            'lastname' => 'B',
            'department_id' => $department->id,
        ]);

        $this->assertCount(2, $department->students);
        $this->assertTrue($department->students->contains($studentA));
        $this->assertTrue($department->students->contains($studentB));
    }

    public function test_student_dashboard_displays_authenticated_student_data_and_department()
    {
        $user = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $department = Department::create([
            'department_id' => 'DICT',
            'college' => 'College of Computing',
            'description' => 'Department of ICT',
        ]);

        Student::create([
            'user_id' => $user->id,
            'student_id' => '2026-9999',
            'name' => 'Maria',
            'lastname' => 'Santos',
            'middlename' => 'Clara',
            'department_id' => $department->id,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Student Information');
        $response->assertSee('2026-9999');
        $response->assertSee('Maria');
        $response->assertSee('Clara');
        $response->assertSee('Santos');
        $response->assertSee('DICT');
        $response->assertSee('College of Computing');
    }

    public function test_student_dashboard_handles_user_without_student_profile_gracefully()
    {
        $userWithoutStudent = User::create([
            'name' => 'No Profile User',
            'email' => 'noprofile@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 1,
        ]);

        $response = $this->actingAs($userWithoutStudent)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('No Student Profile Linked');
        $response->assertDontSee('Maria');
    }

    public function test_departments_and_students_tables_exclude_laravel_timestamps()
    {
        $departmentColumns = \Illuminate\Support\Facades\Schema::getColumnListing('departments');
        $studentColumns = \Illuminate\Support\Facades\Schema::getColumnListing('students');
        $userColumns = \Illuminate\Support\Facades\Schema::getColumnListing('users');

        // Departments must not have timestamps
        $this->assertNotContains('created_at', $departmentColumns);
        $this->assertNotContains('updated_at', $departmentColumns);

        // Students must not have timestamps
        $this->assertNotContains('created_at', $studentColumns);
        $this->assertNotContains('updated_at', $studentColumns);

        // Users must not have timestamps, remember_token, or email_verified_at
        $this->assertNotContains('created_at', $userColumns);
        $this->assertNotContains('updated_at', $userColumns);
        $this->assertNotContains('remember_token', $userColumns);
        $this->assertNotContains('email_verified_at', $userColumns);
    }

    public function test_models_have_timestamps_disabled()
    {
        $department = new Department();
        $student = new Student();
        $user = new User();

        $this->assertFalse($department->timestamps);
        $this->assertFalse($student->timestamps);
        $this->assertFalse($user->timestamps);
    }
}

