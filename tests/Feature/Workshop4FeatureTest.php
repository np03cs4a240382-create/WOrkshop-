<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4FeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_authenticates_user_and_ignores_submitted_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'New Staff',
            'email' => 'staff@example.com',
            'password' => 'CorrectPassword123!',
            'password_confirmation' => 'CorrectPassword123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'New Staff',
            'email' => 'staff@example.com',
            'role' => 'user',
        ]);

        $user = User::query()->where('email', 'staff@example.com')->firstOrFail();

        $this->assertTrue(Hash::check('CorrectPassword123!', $user->password));
        $this->assertNotSame('CorrectPassword123!', $user->password);
    }

    public function test_registration_rejects_invalid_email_and_mismatched_passwords(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'New Staff',
            'email' => 'not-an-email',
            'password' => 'CorrectPassword123!',
            'password_confirmation' => 'DifferentPassword123!',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_registration_rejects_a_duplicate_email(): void
    {
        User::factory()->create(['email' => 'staff@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Another Staff Member',
            'email' => 'staff@example.com',
            'password' => 'CorrectPassword123!',
            'password_confirmation' => 'CorrectPassword123!',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_login_regenerates_the_session_after_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => Hash::make('CorrectPassword123!'),
        ]);
        $this->get(route('login'));
        $sessionIdBeforeLogin = $this->app['session.store']->getId();

        $response = $this->post(route('login.store'), [
            'email' => 'staff@example.com',
            'password' => 'CorrectPassword123!',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionIdBeforeLogin, $this->app['session.store']->getId());
    }

    public function test_invalid_login_uses_a_generic_error_message(): void
    {
        User::factory()->create([
            'email' => 'staff@example.com',
            'password' => Hash::make('CorrectPassword123!'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'staff@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
        $this->assertGuest();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $user = User::factory()->create();

        $response = $this->withSession(['temporary-value' => 'remove-me'])
            ->actingAs($user)
            ->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionMissing('temporary-value');
        $this->assertGuest();
        $this->get(route('courses.index'))->assertRedirect(route('login'));
    }

    public function test_course_and_student_routes_require_authentication(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_manage_course_gate_allows_owners_and_admins_only(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $course = $this->createCourse($owner, 'Laravel Basics');

        $this->assertTrue(Gate::forUser($owner)->allows('manage-course', $course));
        $this->assertFalse(Gate::forUser($otherUser)->allows('manage-course', $course));
        $this->assertTrue(Gate::forUser($admin)->allows('manage-course', $course));
    }

    public function test_regular_users_only_see_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->createCourse($owner, 'Owner Course');
        $this->createCourse($otherUser, 'Other Course');

        $response = $this->actingAs($owner)->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee('Owner Course');
        $response->assertDontSee('Other Course');
    }

    public function test_admins_see_all_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->createCourse($owner, 'Owner Course');
        $this->createCourse($otherUser, 'Other Course');

        $response = $this->actingAs($admin)->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee('Owner Course');
        $response->assertSee('Other Course');
    }

    public function test_students_are_shared_with_authenticated_users(): void
    {
        $student = Student::query()->create([
            'name' => 'Shared Student',
            'email' => 'student@example.com',
            'phone' => '555-0100',
            'address' => 'Training Institute',
            'date_of_birth' => '2000-01-01',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->getJson(route('students.data'));

        $response->assertOk()->assertJsonFragment(['name' => $student->name]);
    }

    public function test_students_can_be_created_without_a_phone_number(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->post(route('students.store'), [
                'name' => 'Student Without Phone',
                'email' => 'no-phone@example.com',
                'address' => 'Training Institute',
                'date_of_birth' => '2000-01-01',
            ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', [
            'email' => 'no-phone@example.com',
            'phone' => null,
        ]);
    }

    public function test_course_creation_uses_authenticated_owner_and_foreign_course_operations_are_forbidden(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->actingAs($owner);

        $response = $this->post(route('courses.store'), [
            ...$this->courseAttributes('Owned Course'),
            'user_id' => $otherUser->id,
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'name' => 'Owned Course',
            'user_id' => $owner->id,
        ]);

        $otherCourse = $this->createCourse($otherUser, 'Private Course');

        $this->get(route('courses.show', $otherCourse))->assertForbidden();
        $this->get(route('courses.edit', $otherCourse))->assertForbidden();
        $this->put(route('courses.update', $otherCourse), $this->courseAttributes('Updated Course'))->assertForbidden();
        $this->delete(route('courses.destroy', $otherCourse))->assertForbidden();
        $this->assertModelExists($otherCourse);
    }

    public function test_admin_seeder_creates_an_admin_with_a_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
    }

    /**
     * @return array<string, bool|int|string>
     */
    private function courseAttributes(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'Course description',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ];
    }

    private function createCourse(User $owner, string $name): Course
    {
        return $owner->courses()->create($this->courseAttributes($name));
    }
}
