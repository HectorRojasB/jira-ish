<?php

use App\Models\Issue;
use App\Models\Project;
use App\Models\Status;

it('belongs to a project', function () {
    $project = Project::factory()->create();
    $status = Status::factory()->for($project)->create();

    expect($status->project)->toBeInstanceOf(Project::class)
        ->and($status->project->id)->toBe($project->id);
});

it('orders issues by rank', function () {
    $status = Status::factory()->create();
    $last = Issue::factory()->for($status)->create(['rank' => 2]);
    $first = Issue::factory()->for($status)->create(['rank' => 1]);

    expect($status->issues()->pluck('id')->all())->toBe([$first->id, $last->id]);
});

test('categories are todo, in_progress, and done', function () {
    expect(Status::CATEGORIES)->toBe(['todo', 'in_progress', 'done']);
});
