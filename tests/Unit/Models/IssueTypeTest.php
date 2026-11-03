<?php

use App\Models\IssueType;
use App\Models\Project;

it('belongs to a project', function () {
    $project = Project::factory()->create();
    $type = IssueType::factory()->for($project)->create();

    expect($type->project)->toBeInstanceOf(Project::class)
        ->and($type->project->id)->toBe($project->id);
});

it('casts is_subtask to a boolean', function () {
    $type = IssueType::factory()->create(['is_subtask' => 1]);

    expect($type->is_subtask)->toBeTrue();
});
