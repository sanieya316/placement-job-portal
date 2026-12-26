<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function jobOfB(): Opportunity
    {
        return Opportunity::where('title', 'Junior Developer B')->firstOrFail();
    }

    private function payload(): array
    {
        return ['title' => 'Changed', 'description' => 'Changed', 'status' => 'active'];
    }

    public function test_employer_cannot_change_another_employers_job(): void
    {
        $this->actingAs($this->user('employer.a@example.com'));

        $this->putJson("/opportunities/{$this->jobOfB()->id}", $this->payload())->assertForbidden();
        $this->deleteJson("/opportunities/{$this->jobOfB()->id}")->assertForbidden();
        $this->assertDatabaseHas('opportunities', ['title' => 'Junior Developer B']);
    }

    public function test_employer_can_manage_own_job(): void
    {
        $this->actingAs($this->user('employer.b@example.com'));
        $id = $this->jobOfB()->id;

        $this->postJson('/opportunities', $this->payload())->assertCreated();
        $this->putJson("/opportunities/$id", $this->payload())->assertOk();
        $this->deleteJson("/opportunities/$id")->assertNoContent();
    }

    public function test_candidate_cannot_create_company_or_job(): void
    {
        $this->actingAs($this->user('candidate.1@example.com'));

        $this->postJson('/companies', ['name' => 'X'])->assertForbidden();
        $this->postJson('/opportunities', $this->payload())->assertForbidden();
    }

    public function test_candidate_can_manage_own_profile(): void
    {
        $this->actingAs($this->user('candidate.1@example.com'));

        $this->putJson('/candidate-profile', ['headline' => 'New', 'skills' => ['Git']])
            ->assertOk()
            ->assertJsonPath('data.skills.0', 'Git');
        $this->getJson('/candidate-profile')->assertOk();
        $this->deleteJson('/candidate-profile')->assertNoContent();
    }

    public function test_application_policy_protects_other_users(): void
    {
        $application = Application::where('candidate_id', $this->user('candidate.1@example.com')->id)->firstOrFail();

        $this->assertTrue($this->user('employer.a@example.com')->can('update', $application));
        $this->assertFalse($this->user('employer.b@example.com')->can('view', $application));
        $this->assertFalse($this->user('candidate.2@example.com')->can('view', $application));
    }

    public function test_admin_role_is_rejected_at_registration(): void
    {
        $this->post('/register', [
            'name' => 'Bad',
            'email' => 'bad@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'bad@example.com']);
    }
}
