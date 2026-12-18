<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5FeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_only_returns_matching_courses_owned_by_the_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedCourse = $this->createCourse($user, 'Laravel Fundamentals');
        $this->createCourse($otherUser, 'Laravel Administration');
        $this->createCourse($user, 'Database Design');

        $response = $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'laravel']));

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment([
            'id' => $ownedCourse->id,
            'name' => 'Laravel Fundamentals',
        ]);
    }

    public function test_admin_course_search_includes_matching_courses_from_all_users(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->createCourse($owner, 'Laravel Fundamentals');
        $this->createCourse($otherUser, 'Laravel Administration');

        $response = $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'laravel']));

        $response->assertOk();
        $response->assertJsonCount(2);
    }

    public function test_student_page_returns_a_view_without_rendering_student_records(): void
    {
        Student::query()->create($this->studentAttributes('Searchable Student', 'student@example.com'));

        $response = $this->actingAs(User::factory()->create())
            ->get(route('students.index'));

        $response->assertOk();
        $response->assertSee('student-search');
        $response->assertSee('student-table-body');
        $response->assertDontSee('Searchable Student');
    }

    public function test_student_data_returns_the_requested_server_side_page(): void
    {
        $user = User::factory()->create();

        for ($number = 1; $number <= 21; $number++) {
            Student::query()->create($this->studentAttributes(
                sprintf('Student %02d', $number),
                sprintf('student%02d@example.com', $number)
            ));
        }

        $response = $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 2]));

        $response->assertOk();
        $response->assertJsonCount(10, 'students');
        $response->assertJsonPath('current_page', 2);
        $response->assertJsonPath('last_page', 3);
        $response->assertJsonPath('students.0.name', 'Student 11');
    }

    public function test_student_data_filters_by_search_and_clamps_to_last_page(): void
    {
        $user = User::factory()->create();
        Student::query()->create($this->studentAttributes('Unique Student', 'unique@example.com'));

        $response = $this->actingAs($user)
            ->getJson(route('students.data', [
                'search' => 'Unique',
                'page' => 8,
            ]));

        $response->assertOk();
        $response->assertJsonCount(1, 'students');
        $response->assertJsonPath('current_page', 1);
        $response->assertJsonPath('last_page', 1);
        $response->assertJsonPath('students.0.name', 'Unique Student');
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

    private function createCourse(User $user, string $name): Course
    {
        return $user->courses()->create($this->courseAttributes($name));
    }

    /**
     * @return array<string, string>
     */
    private function studentAttributes(string $name, string $email): array
    {
        return [
            'name' => $name,
            'email' => $email,
            'phone' => '555-0100',
            'address' => 'Training Institute',
            'date_of_birth' => '2000-01-01',
        ];
    }
}
