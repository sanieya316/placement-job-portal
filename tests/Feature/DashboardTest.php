<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function login(string $email): void
    {
        $this->actingAs(User::where('email', $email)->firstOrFail());
    }

    public function test_candidate_sees_real_data(): void
    {
        $this->login('candidate.2@example.com');

        $this->get('/dashboard')->assertInertia(fn (Page $page) => $page
            ->component('Dashboard/Candidate')
            ->where('completeness', 80)
            ->where('statusCounts.shortlisted', 1)
            ->where('activeJobs', 2)
            ->has('timeline', 2)
            ->missing('auth.user.password')
            ->missing('auth.user.created_at'));
    }

    public function test_employer_sees_only_their_own_numbers(): void
    {
        $this->login('employer.a@example.com');
        $this->get('/dashboard')->assertInertia(fn (Page $page) => $page
            ->component('Dashboard/Employer')
            ->where('jobs.published', 1)
            ->where('funnel.total', 3)
            ->where('funnel.shortlisted', 1)
            ->where('funnel.hired', 1));

        $this->login('employer.b@example.com');
        $this->get('/dashboard')->assertInertia(fn (Page $page) => $page->where('funnel.total', 0));
    }

    public function test_only_employers_can_post_jobs(): void
    {
        $data = ['title' => 'Designer', 'description' => 'Synthetic', 'status' => 'draft'];

        $this->login('candidate.1@example.com');
        $this->get('/jobs/create')->assertForbidden();
        $this->post('/jobs', $data)->assertForbidden();

        $this->login('employer.a@example.com');
        $this->post('/jobs', $data)->assertRedirect('/dashboard')->assertSessionHas('success');
        $this->assertDatabaseHas('opportunities', ['title' => 'Designer', 'status' => 'draft']);
    }
}
