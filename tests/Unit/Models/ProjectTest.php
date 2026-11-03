<?php

use App\Models\Issue;
use App\Models\IssueType;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\SoftDeletes;

it('belongs to a workspace', function () {
    $workspace = Workspace::factory()->create();
    $project = Project::factory()->for($workspace)->create();

    expect($project->workspace)->toBeInstanceOf(Workspace::class)
        ->and($project->workspace->id)->toBe($workspace->id);
});

it('belongs to a lead', function () {
    $lead = User::factory()->create();
    $project = Project::factory()->create(['lead_id' => $lead->id]);

    expect($project->lead)->toBeInstanceOf(User::class)
        ->and($project->lead->id)->toBe($lead->id);
});

it('has many members with a pivot role', function () {
    $project = Project::factory()->create();
    $member = User::factory()->create();
    $project->members()->attach($member, ['role' => 'viewer']);

    $attached = $project->members()->first();

    expect($attached->id)->toBe($member->id)
        ->and($attached->pivot->role)->toBe('viewer');
});

it('orders statuses by position', function () {
    $project = Project::factory()->create();
    $last = Status::factory()->for($project)->create(['position' => 2]);
    $first = Status::factory()->for($project)->create(['position' => 1]);

    expect($project->statuses()->pluck('id')->all())->toBe([$first->id, $last->id]);
});

it('has many issue types', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();

    expect($project->issueTypes()->pluck('id'))->toContain($type->id);
});

it('has many issues', function () {
    $project = Project::factory()->create();
    $issue = Issue::factory()->for($project)->create();

    expect($project->issues()->pluck('id'))->toContain($issue->id);
});

it('resolves route bindings by key', function () {
    $project = Project::factory()->create();

    expect($project->getRouteKeyName())->toBe('key');
});

it('soft deletes instead of removing the record', function () {
    expect(class_uses_recursive(Project::class))->toHaveKey(SoftDeletes::class);

    $project = Project::factory()->create();
    $project->delete();

    expect(Project::find($project->id))->toBeNull()
        ->and(Project::withTrashed()->find($project->id))->not->toBeNull();
});
