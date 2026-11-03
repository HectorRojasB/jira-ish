<?php

use App\Models\ActivityLog;
use App\Models\Issue;
use App\Models\User;

it('belongs to an issue', function () {
    $issue = Issue::factory()->create();
    $log = ActivityLog::factory()->for($issue)->create();

    expect($log->issue)->toBeInstanceOf(Issue::class)
        ->and($log->issue->id)->toBe($issue->id);
});

it('belongs to a user', function () {
    $user = User::factory()->create();
    $log = ActivityLog::factory()->create(['user_id' => $user->id]);

    expect($log->user)->toBeInstanceOf(User::class)
        ->and($log->user->id)->toBe($user->id);
});

it('allows a null user when the actor is removed', function () {
    $log = ActivityLog::factory()->create(['user_id' => null]);

    expect($log->user)->toBeNull();
});

test('the table is append-only with no updated_at timestamp', function () {
    expect(ActivityLog::UPDATED_AT)->toBeNull();
});
