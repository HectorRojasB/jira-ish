<?php

use App\Actions\Issues\CreateIssue;
use App\Models\ActivityLog;
use App\Models\Issue;
use App\Models\IssueType;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;

it('assigns sequential numbers per project and advances the counter', function () {
    $project = Project::factory()->create(['issue_counter' => 0]);
    $type = IssueType::factory()->for($project)->create();
    Status::factory()->for($project)->create();
    $reporter = User::factory()->create();

    $first = (new CreateIssue)->handle($project, $reporter, ['title' => 'First', 'type_id' => $type->id]);
    $second = (new CreateIssue)->handle($project, $reporter, ['title' => 'Second', 'type_id' => $type->id]);

    expect($first->number)->toBe(1)
        ->and($second->number)->toBe(2)
        ->and($project->refresh()->issue_counter)->toBe(2);
});

it('numbers issues independently per project', function () {
    $projectA = Project::factory()->create(['issue_counter' => 0]);
    $projectB = Project::factory()->create(['issue_counter' => 0]);
    Status::factory()->for($projectA)->create();
    Status::factory()->for($projectB)->create();
    $reporter = User::factory()->create();

    $issueA = (new CreateIssue)->handle($projectA, $reporter, [
        'title' => 'A issue',
        'type_id' => IssueType::factory()->for($projectA)->create()->id,
    ]);
    $issueB = (new CreateIssue)->handle($projectB, $reporter, [
        'title' => 'B issue',
        'type_id' => IssueType::factory()->for($projectB)->create()->id,
    ]);

    expect($issueA->number)->toBe(1)
        ->and($issueB->number)->toBe(1);
});

it('builds the issue key from the project key and the assigned number', function () {
    $project = Project::factory()->create(['key' => 'WEB', 'issue_counter' => 0]);
    $type = IssueType::factory()->for($project)->create();
    Status::factory()->for($project)->create();
    $reporter = User::factory()->create();

    $issue = (new CreateIssue)->handle($project, $reporter, ['title' => 'Issue', 'type_id' => $type->id]);

    expect($issue->key)->toBe('WEB-1');
});

it('defaults to the first status by position when none is given', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    $reporter = User::factory()->create();
    $second = Status::factory()->for($project)->create(['position' => 2]);
    $first = Status::factory()->for($project)->create(['position' => 1]);

    $issue = (new CreateIssue)->handle($project, $reporter, ['title' => 'Issue', 'type_id' => $type->id]);

    expect($issue->status_id)->toBe($first->id)
        ->and($issue->status_id)->not->toBe($second->id);
});

it('uses the given status when one is provided', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    $reporter = User::factory()->create();
    $status = Status::factory()->for($project)->create();

    $issue = (new CreateIssue)->handle($project, $reporter, [
        'title' => 'Issue',
        'type_id' => $type->id,
        'status_id' => $status->id,
    ]);

    expect($issue->status_id)->toBe($status->id);
});

it('ranks the first issue in an empty column at the base step', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    $status = Status::factory()->for($project)->create();
    $reporter = User::factory()->create();

    $issue = (new CreateIssue)->handle($project, $reporter, [
        'title' => 'Issue',
        'type_id' => $type->id,
        'status_id' => $status->id,
    ]);

    expect((float) $issue->rank)->toBe((float) CreateIssue::RANK_STEP);
});

it('ranks a new issue after the last issue in the same column', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    $status = Status::factory()->for($project)->create();
    $reporter = User::factory()->create();
    Issue::factory()->for($project)->for($status)->create(['rank' => 500]);

    $issue = (new CreateIssue)->handle($project, $reporter, [
        'title' => 'Issue',
        'type_id' => $type->id,
        'status_id' => $status->id,
    ]);

    expect((float) $issue->rank)->toBe(500.0 + CreateIssue::RANK_STEP);
});

it('does not rank past issues in a different column', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    $otherStatus = Status::factory()->for($project)->create();
    $targetStatus = Status::factory()->for($project)->create();
    $reporter = User::factory()->create();
    Issue::factory()->for($project)->for($otherStatus)->create(['rank' => 9000]);

    $issue = (new CreateIssue)->handle($project, $reporter, [
        'title' => 'Issue',
        'type_id' => $type->id,
        'status_id' => $targetStatus->id,
    ]);

    expect((float) $issue->rank)->toBe((float) CreateIssue::RANK_STEP);
});

it('sets the reporter regardless of the given data', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    Status::factory()->for($project)->create();
    $reporter = User::factory()->create();
    $otherUser = User::factory()->create();

    $issue = (new CreateIssue)->handle($project, $reporter, [
        'title' => 'Issue',
        'type_id' => $type->id,
        'reporter_id' => $otherUser->id,
    ]);

    expect($issue->reporter_id)->toBe($reporter->id);
});

it('logs a created activity entry attributed to the reporter', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    Status::factory()->for($project)->create();
    $reporter = User::factory()->create();

    $issue = (new CreateIssue)->handle($project, $reporter, ['title' => 'Issue', 'type_id' => $type->id]);

    $log = ActivityLog::where('issue_id', $issue->id)->first();

    expect($log)->not->toBeNull()
        ->and($log->event)->toBe('created')
        ->and($log->user_id)->toBe($reporter->id);
});

it('returns the issue with the project relation already loaded', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    Status::factory()->for($project)->create();
    $reporter = User::factory()->create();

    $issue = (new CreateIssue)->handle($project, $reporter, ['title' => 'Issue', 'type_id' => $type->id]);

    expect($issue->relationLoaded('project'))->toBeTrue()
        ->and($issue->project->id)->toBe($project->id);
});

it('persists the created issue to the database', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();
    Status::factory()->for($project)->create();
    $reporter = User::factory()->create();

    $issue = (new CreateIssue)->handle($project, $reporter, ['title' => 'Issue', 'type_id' => $type->id]);

    $this->assertModelExists($issue);
});
