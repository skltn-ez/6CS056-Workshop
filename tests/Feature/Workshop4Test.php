<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receives_default_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Welcome, Alice! Your account has been created.');

        $user = User::where('email', 'alice@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertFalse($user->isAdmin());
        $this->assertNotSame('Secret123!', $user->password);
        $this->assertTrue(Hash::check('Secret123!', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validation_rejects_invalid_input(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);

        $duplicate = $this->post('/register', [
            'name' => 'Bob',
            'email' => 'taken@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ]);

        $duplicate->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_user_can_login_and_logout_with_session_regeneration(): void
    {
        $user = User::factory()->create([
            'email' => 'bob@example.com',
            'password' => 'Secret123!',
        ]);

        $this->get('/login')->assertOk();
        $oldSessionId = session()->getId();

        $login = $this->post('/login', [
            'email' => 'bob@example.com',
            'password' => 'Secret123!',
            'remember' => '1',
        ]);

        $login->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', "Welcome back, {$user->name}! You are logged in as user.");
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->assertNotNull($user->fresh()->remember_token);

        $logout = $this->post('/logout');
        $logout->assertRedirect(route('login'))
            ->assertSessionHas('success', "{$user->name} has been logged out.");
        $this->assertGuest();

        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
    }

    public function test_invalid_login_returns_generic_email_error(): void
    {
        User::factory()->create([
            'email' => 'bob@example.com',
            'password' => 'Secret123!',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'bob@example.com',
            'password' => 'WrongPassword!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_guests_cannot_access_protected_routes(): void
    {
        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/courses/create')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
        $this->get('/students/create')->assertRedirect(route('login'));
    }

    public function test_navbar_renders_links_based_on_auth_state(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Register')
            ->assertSee('Login')
            ->assertDontSee('Log out');

        $user = User::factory()->create(['name' => 'Jane Doe']);
        $user->role = 'user';
        $user->save();

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertSee('Courses')
            ->assertSee('Students')
            ->assertSee('Jane Doe')
            ->assertSee('user')
            ->assertSee('Log out');
    }

    public function test_admin_seeder_is_idempotent_and_sets_admin_role(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@example.com')->first();
        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue($admin->isAdmin());
        $this->assertSame(1, User::where('email', 'admin@example.com')->count());
    }

    public function test_course_ownership_and_gate_authorization(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $this->actingAs($owner)->post('/courses', [
            'name' => 'Laravel Security',
            'description' => 'Gates and auth',
            'duration' => 6,
            'fee' => 250.00,
            'difficulty' => 'Medium',
            'is_active' => 1,
            'user_id' => $other->id,
        ])->assertRedirect(route('courses.index'));

        $course = Course::firstOrFail();
        $this->assertSame($owner->id, $course->user_id);

        $otherCourse = $other->courses()->create([
            'name' => 'Other Private Course',
            'description' => 'Only for other user',
            'duration' => 4,
            'fee' => 150.00,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ]);

        // Owner sees own course, not other's
        $this->actingAs($owner)->get('/courses')
            ->assertOk()
            ->assertSee('Laravel Security')
            ->assertDontSee('Other Private Course');

        // Other user cannot view/edit/update/delete owner's course
        $this->actingAs($other)->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($other)->get(route('courses.edit', $course))->assertForbidden();
        $this->actingAs($other)->put(route('courses.update', $course), [
            'name' => 'Hacked',
            'description' => 'Hacked',
            'duration' => 1,
            'fee' => 10,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ])->assertForbidden();
        $this->actingAs($other)->delete(route('courses.destroy', $course))->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $course->id]);

        // Admin sees all courses and can manage any course
        $this->actingAs($admin)->get('/courses')
            ->assertOk()
            ->assertSee('Laravel Security')
            ->assertSee('Other Private Course');

        $this->actingAs($admin)->get(route('courses.show', $course))->assertOk();
        $this->actingAs($admin)->get(route('courses.edit', $course))->assertOk();
        $this->actingAs($admin)->put(route('courses.update', $course), [
            'name' => 'Laravel Security Updated',
            'description' => 'Updated by admin',
            'duration' => 8,
            'fee' => 300.00,
            'difficulty' => 'Hard',
            'is_active' => 1,
        ])->assertRedirect(route('courses.index'));
        $this->assertSame('Laravel Security Updated', $course->fresh()->name);

        $this->actingAs($admin)->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_students_are_shared_across_all_authenticated_users(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $this->actingAs($userA)->post('/students', [
            'name' => 'Student One',
            'email' => 'student1@example.com',
            'phone' => '1234567890',
        ])->assertRedirect(route('students.index'));

        $student = Student::firstOrFail();

        $this->actingAs($userB)->get('/students')
            ->assertOk()
            ->assertSee('Student One');
        $this->actingAs($userB)->get(route('students.show', $student))->assertOk();
        $this->actingAs($userB)->get(route('students.edit', $student))->assertOk();
        $this->actingAs($userB)->put(route('students.update', $student), [
            'name' => 'Student One Updated',
            'email' => 'student1@example.com',
            'phone' => '0987654321',
        ])->assertRedirect(route('students.index'));
        $this->actingAs($userB)->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
