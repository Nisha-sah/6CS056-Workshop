<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_form_accepts_valid_submission(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('students.store'), [
                'name' => 'Morgan Lee',
                'email' => 'morgan.lee@example.com',
                'phone' => '555-0101',
                'address' => '42 College Road',
                'date_of_birth' => '2000-01-15',
            ])
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'name' => 'Morgan Lee',
            'email' => 'morgan.lee@example.com',
            'phone' => '555-0101',
        ]);
    }

    public function test_student_form_displays_validation_errors(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('students.create'))
            ->followingRedirects()
            ->post(route('students.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => '',
            ])
            ->assertOk()
            ->assertSee('The name field is required.')
            ->assertSee('The email field must be a valid email address.')
            ->assertSee('The phone field is required.');
    }

    public function test_course_form_accepts_valid_submission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('courses.store'), [
                'name' => 'Web Development',
                'description' => 'An introduction to web development.',
                'duration' => 8,
                'fee' => 250.00,
                'difficulty' => 'Medium',
                'is_active' => 1,
            ])
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'user_id' => $user->id,
            'name' => 'Web Development',
            'difficulty' => 'Medium',
        ]);
    }

    public function test_course_form_displays_validation_errors(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('courses.create'))
            ->followingRedirects()
            ->post(route('courses.store'), [
                'name' => '',
                'duration' => 0,
                'fee' => -1,
                'difficulty' => 'Impossible',
            ])
            ->assertOk()
            ->assertSee('The name field is required.')
            ->assertSee('The duration field must be at least 1.')
            ->assertSee('The fee field must be at least 0.')
            ->assertSee('The selected difficulty is invalid.');

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_and_student_detail_pages_render_record_information(): void
    {
        $user = User::factory()->create();
        $course = $user->courses()->create([
            'name' => 'Web Development',
            'description' => 'An introduction to web development.',
            'duration' => 8,
            'fee' => 250.00,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);
        $student = Student::create([
            'name' => 'Morgan Lee',
            'email' => 'morgan.lee@example.com',
            'phone' => '555-0101',
            'address' => '42 College Road',
            'date_of_birth' => '2000-01-15',
        ]);

        $this->actingAs($user)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Course Details')
            ->assertSee('Web Development')
            ->assertSee('Description');

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Student Details')
            ->assertSee('Morgan Lee')
            ->assertSee('Back to Students');
    }

    public function test_authentication_pages_render(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Login Account')
            ->assertSee('Register here');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Register Account')
            ->assertSee('Login here');
    }
}
