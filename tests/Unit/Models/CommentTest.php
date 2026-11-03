<?php

use App\Models\Comment;
use App\Models\Issue;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;

it('belongs to an issue', function () {
    $issue = Issue::factory()->create();
    $comment = Comment::factory()->for($issue)->create();

    expect($comment->issue)->toBeInstanceOf(Issue::class)
        ->and($comment->issue->id)->toBe($issue->id);
});

it('belongs to a user', function () {
    $user = User::factory()->create();
    $comment = Comment::factory()->create(['user_id' => $user->id]);

    expect($comment->user)->toBeInstanceOf(User::class)
        ->and($comment->user->id)->toBe($user->id);
});

it('soft deletes instead of removing the record', function () {
    expect(class_uses_recursive(Comment::class))->toHaveKey(SoftDeletes::class);

    $comment = Comment::factory()->create();
    $comment->delete();

    expect(Comment::find($comment->id))->toBeNull()
        ->and(Comment::withTrashed()->find($comment->id))->not->toBeNull();
});
