<?php

namespace Tests\Feature;

use App\Models\Opportunity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function token(string $email): string
    {
        return $this->postJson('/api/v1/auth/login', ['email' => $email, 'password' => 'password'])
            ->assertOk()
            ->json('data.token');
    }

    public function test_login_errors_and_missing_token(): void
    {
        $this->getJson('/api/v1/opportunities')->assertUnauthorized();
        $this->postJson('/api/v1/auth/login', [])->assertUnprocessable();
        $this->postJson('/api/v1/auth/login', ['email' => 'candidate.1@example.com', 'password' => 'wrong'])
            ->assertUnauthorized();
    }

    public function test_apply_once_then_conflict(): void
    {
        $job = Opportunity::where('title', 'Junior Developer B')->firstOrFail();
        $this->withToken($this->token('candidate.1@example.com'));

        $this->postJson("/api/v1/opportunities/{$job->id}/apply")->assertCreated();
        $this->postJson("/api/v1/opportunities/{$job->id}/apply")->assertConflict();
        $this->getJson('/api/v1/applications')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_token_is_limited_to_its_role(): void
    {
        $this->withToken($this->token('candidate.1@example.com'));

        $this->postJson('/api/v1/opportunities', [])->assertForbidden();
        $this->getJson('/api/v1/opportunities/999')->assertNotFound()
            ->assertExactJson(['message' => 'Resource not found.']);
    }

    public function test_employer_sees_applicants_without_private_fields(): void
    {
        $this->withToken($this->token('employer.a@example.com'));

        $response = $this->getJson('/api/v1/applications')->assertOk()->assertJsonCount(3, 'data');
        $this->assertStringNotContainsString('email', $response->getContent());
        $this->assertStringNotContainsString('password', $response->getContent());
    }
}
