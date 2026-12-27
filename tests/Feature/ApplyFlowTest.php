<?php

namespace Tests\Feature;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class ApplyFlowTest extends TestCase
{
    use RefreshDatabase;

    private const LETTER = 'I would like to apply for this role.';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
        $this->actingAs(User::where('email', 'candidate.1@example.com')->firstOrFail());
    }

    private function job(string $title): Opportunity
    {
        return Opportunity::where('title', $title)->firstOrFail();
    }

    public function test_listing_filters_and_hides_expired_jobs(): void
    {
        $this->get('/jobs')->assertInertia(fn (Page $page) => $page->has('jobs.data', 2));
        $this->get('/jobs?work_mode=hybrid&city=rawal&type=internship&q=company+b')
            ->assertInertia(fn (Page $page) => $page
                ->has('jobs.data', 1)
                ->where('jobs.data.0.title', 'Junior Developer B'));
        $this->get('/jobs?work_mode=moon')->assertSessionHasErrors('work_mode');
    }

    public function test_candidate_applies_once_with_a_private_resume(): void
    {
        $job = $this->job('Junior Developer B');
        $data = [
            'cover_letter' => self::LETTER,
            'resume' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ];

        $this->get("/jobs/{$job->id}")->assertInertia(fn (Page $page) => $page->where('applyState', 'apply')
            ->where('job.company.name', 'Sample Company B'));
        $this->post("/jobs/{$job->id}/apply", $data)->assertRedirect("/jobs/{$job->id}")->assertSessionHas('success');

        $application = $job->applications()->firstOrFail();
        Storage::disk('local')->assertExists($application->resume_path);

        $this->get("/jobs/{$job->id}")->assertInertia(fn (Page $page) => $page->where('applyState', 'applied'));
        $this->post("/jobs/{$job->id}/apply", $data)->assertSessionHasErrors('application');
        $this->assertSame(1, $job->applications()->count());
    }

    public function test_invalid_and_expired_applications_are_rejected(): void
    {
        $open = $this->job('Junior Developer B');
        $this->post("/jobs/{$open->id}/apply", [
            'cover_letter' => 'short',
            'resume' => UploadedFile::fake()->create('cv.exe', 10),
        ])->assertSessionHasErrors(['cover_letter', 'resume']);
        $this->post("/jobs/{$open->id}/apply", [
            'cover_letter' => self::LETTER,
            'resume' => UploadedFile::fake()->create('cv.pdf', 3000, 'application/pdf'),
        ])->assertSessionHasErrors('resume');

        $expired = $this->job('Expired Internship B');
        $this->get("/jobs/{$expired->id}")->assertInertia(fn (Page $page) => $page->where('applyState', 'closed'));
        $this->post("/jobs/{$expired->id}/apply", ['cover_letter' => self::LETTER])->assertSessionHasErrors('application');
        $this->assertSame(0, $expired->applications()->count());
    }

    public function test_employer_cannot_apply(): void
    {
        $this->actingAs(User::where('email', 'employer.a@example.com')->firstOrFail());

        $this->post("/jobs/{$this->job('Junior Developer B')->id}/apply", ['cover_letter' => self::LETTER])
            ->assertForbidden();
    }
}
