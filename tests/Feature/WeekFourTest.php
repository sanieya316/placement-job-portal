<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\Opportunity;
use App\Models\User;
use App\Notifications\ApplicationStatusChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use LogicException;
use Tests\TestCase;

class WeekFourTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
        Notification::fake();
    }

    private function user(string $email): User
    {
        return User::where('email', "{$email}@example.com")->firstOrFail();
    }

    private function applicationOf(string $email): Application
    {
        return $this->user($email)->applications()->firstOrFail();
    }

    public function test_search_returns_only_public_matching_candidates(): void
    {
        $this->actingAs($this->user('employer.a'));

        $this->getJson('/candidates')->assertOk()->assertJsonCount(2, 'data')->assertJsonMissingPath('data.0.email');
        $this->getJson('/candidates?skills[]=PHP&skills[]=Laravel&city=Rawalpindi&min_experience=2&q=developer')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Candidate 2');

        $this->actingAs($this->user('candidate.1'))->getJson('/candidates')->assertForbidden();
    }

    public function test_status_changes_are_authorized_logged_and_notified(): void
    {
        $application = $this->applicationOf('candidate.1');
        $url = "/applications/{$application->id}/status";

        $this->actingAs($this->user('employer.b'))->patchJson($url, ['status' => 'screening'])->assertForbidden();
        $this->actingAs($this->user('candidate.1'))->patchJson($url, ['status' => 'hired'])->assertForbidden();
        $this->actingAs($this->user('employer.a'))->patchJson($url, ['status' => 'withdrawn'])->assertForbidden();
        $this->patchJson($url, ['status' => 'hired'])->assertUnprocessable();
        Notification::assertNothingSent();

        $this->patchJson($url, ['status' => 'screening'])->assertOk()->assertJsonPath('data.status', 'screening');
        Notification::assertSentTo($this->user('candidate.1'), ApplicationStatusChangedNotification::class,
            fn ($notification) => $notification->afterCommit === true && $notification->to === 'screening');

        $log = ActivityLog::where('action', 'application.status_changed')->sole();
        $this->assertSame(['from' => 'submitted', 'to' => 'screening'], $log->metadata);

        $this->actingAs($this->user('candidate.1'))->patchJson($url, ['status' => 'withdrawn'])->assertOk();

        $this->expectException(LogicException::class);
        $log->update(['action' => 'changed']);
    }

    public function test_publish_close_and_moderation_are_logged(): void
    {
        $this->actingAs($this->user('employer.a'));
        $data = ['title' => 'New role', 'description' => 'Test', 'status' => 'active'];
        $id = $this->postJson('/opportunities', $data)->assertSuccessful()->json('data.id');
        $this->putJson("/opportunities/{$id}", ['status' => 'closed'] + $data)->assertOk();

        $job = Opportunity::where('title', 'Junior Developer B')->firstOrFail();
        $url = "/admin/opportunities/{$job->id}/close";
        $this->patchJson($url, ['reason' => 'Spam'])->assertForbidden();

        $admin = $this->user('candidate.1');
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin)->patchJson($url, ['reason' => 'Spam'])->assertNoContent();

        $this->assertSame(
            ['opportunity.published', 'opportunity.closed', 'admin.opportunity_closed'],
            ActivityLog::orderBy('id')->pluck('action')->all(),
        );
    }

    public function test_resume_is_renamed_and_only_authorized_users_download_it(): void
    {
        $job = Opportunity::where('title', 'Junior Developer B')->firstOrFail();
        $candidate = $this->user('candidate.1');

        $this->actingAs($candidate)->post("/jobs/{$job->id}/apply", [
            'cover_letter' => 'I would like to apply for this role.',
            'resume' => UploadedFile::fake()->create('my cv.pdf', 4000, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $application = $job->applications()->firstOrFail();
        $this->assertMatchesRegularExpression("#^resumes/{$candidate->id}/[0-9a-f-]{36}\.pdf$#", $application->resume_path);

        $url = "/applications/{$application->id}/resume";
        $this->get($url)->assertOk()->assertDownload("resume-{$application->id}.pdf");
        $this->actingAs($this->user('employer.b'))->get($url)->assertOk();
        $this->actingAs($this->user('employer.a'))->get($url)->assertForbidden();
        $this->actingAs($this->user('candidate.2'))->get($url)->assertForbidden();
        auth()->logout();
        $this->get($url)->assertRedirect('/login');
    }
}
