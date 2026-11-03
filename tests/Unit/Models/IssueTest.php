<?php

use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\Issue;
use App\Models\IssueType;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\SoftDeletes;

it('belongs to a project', function () {
    $project = Project::factory()->create();
    $issue = Issue::factory()->for($project)->create();

    expect($issue->project)->toBeInstanceOf(Project::class)
        ->and($issue->project->id)->toBe($project->id);
});

it('belongs to a type', function () {
    $type = IssueType::factory()->create();
    $issue = Issue::factory()->create(['type_id' => $type->id]);

    expect($issue->type)->toBeInstanceOf(IssueType::class)
        ->and($issue->type->id)->toBe($type->id);
});

it('belongs to a status', function () {
    $status = Status::factory()->create();
    $issue = Issue::factory()->for($status)->create();

    expect($issue->status)->toBeInstanceOf(Status::class)
        ->and($issue->status->id)->toBe($status->id);
});

it('belongs to a reporter', function () {
    $reporter = User::factory()->create();
    $issue = Issue::factory()->create(['reporter_id' => $reporter->id]);

    expect($issue->reporter)->toBeInstanceOf(User::class)
        ->and($issue->reporter->id)->toBe($reporter->id);
});

it('belongs to an assignee', function () {
    $assignee = User::factory()->create();
    $issue = Issue::factory()->create(['assignee_id' => $assignee->id]);

    expect($issue->assignee)->toBeInstanceOf(User::class)
        ->and($issue->assignee->id)->toBe($assignee->id);
});

it('has no assignee by default', function () {
    $issue = Issue::factory()->create();

    expect($issue->assignee)->toBeNull();
});

it('belongs to a parent issue and lists its subtasks', function () {
    $parent = Issue::factory()->create();
    $subtask = Issue::factory()->create(['parent_id' => $parent->id]);

    expect($subtask->parent)->toBeInstanceOf(Issue::class)
        ->and($subtask->parent->id)->toBe($parent->id)
        ->and($parent->subtasks()->pluck('id'))->toContain($subtask->id);
});

it('belongs to an epic', function () {
    $epic = Issue::factory()->create();
    $issue = Issue::factory()->create(['epic_id' => $epic->id]);

    expect($issue->epic)->toBeInstanceOf(Issue::class)
        ->and($issue->epic->id)->toBe($epic->id);
});

it('orders comments by newest first', function () {
    $issue = Issue::factory()->create();
    $older = Comment::factory()->for($issue)->create(['created_at' => now()->subDay()]);
    $newer = Comment::factory()->for($issue)->create(['created_at' => now()]);

    expect($issue->comments()->pluck('id')->all())->toBe([$newer->id, $older->id]);
});

it('orders activity by newest first', function () {
    $issue = Issue::factory()->create();
    $older = ActivityLog::factory()->for($issue)->create(['created_at' => now()->subDay()]);
    $newer = ActivityLog::factory()->for($issue)->create(['created_at' => now()]);

    expect($issue->activity()->pluck('id')->all())->toBe([$newer->id, $older->id]);
});

it('builds its key from the project key and issue number', function () {
    $project = Project::factory()->create(['key' => 'WEB']);
    $issue = Issue::factory()->for($project)->create(['number' => 123]);

    expect($issue->key)->toBe('WEB-123');
});

it('casts numeric and date attributes', function () {
    $issue = Issue::factory()->create([
        'number' => '42',
        'story_points' => '5',
        'due_date' => '2026-12-01',
        'rank' => '1.5',
    ]);

    expect($issue->number)->toBeInt()
        ->and($issue->story_points)->toBeInt()
        ->and($issue->due_date)->toBeInstanceOf(CarbonImmutable::class)
        ->and((string) $issue->rank)->toBe('1.5000000000');
});

test('priorities are lowest, low, medium, high, and highest', function () {
    expect(Issue::PRIORITIES)->toBe(['lowest', 'low', 'medium', 'high', 'highest']);
});

it('soft deletes instead of removing the record', function () {
    expect(class_uses_recursive(Issue::class))->toHaveKey(SoftDeletes::class);

    $issue = Issue::factory()->create();
    $issue->delete();

    expect(Issue::find($issue->id))->toBeNull()
        ->and(Issue::withTrashed()->find($issue->id))->not->toBeNull();
});
