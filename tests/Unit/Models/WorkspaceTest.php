<?php

use App\Models\Project;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\SoftDeletes;

it('belongs to an owner', function () {
    $owner = User::factory()->create();
    $workspace = Workspace::factory()->create(['owner_id' => $owner->id]);

    expect($workspace->owner)->toBeInstanceOf(User::class)
        ->and($workspace->owner->id)->toBe($owner->id);
});

it('has many members with a pivot role', function () {
    $workspace = Workspace::factory()->create();
    $member = User::factory()->create();
    $workspace->members()->attach($member, ['role' => 'admin']);

    $attached = $workspace->members()->first();

    expect($attached->id)->toBe($member->id)
        ->and($attached->pivot->role)->toBe('admin');
});

it('has many projects', function () {
    $workspace = Workspace::factory()->create();
    $project = Project::factory()->for($workspace)->create();

    expect($workspace->projects()->pluck('id'))->toContain($project->id);
});

it('resolves route bindings by slug', function () {
    $workspace = Workspace::factory()->create();

    expect($workspace->getRouteKeyName())->toBe('slug');
});

it('soft deletes instead of removing the record', function () {
    expect(class_uses_recursive(Workspace::class))->toHaveKey(SoftDeletes::class);

    $workspace = Workspace::factory()->create();
    $workspace->delete();

    expect(Workspace::find($workspace->id))->toBeNull()
        ->and(Workspace::withTrashed()->find($workspace->id))->not->toBeNull();
});
