<?php

namespace App\Models;

use Database\Factories\IssueFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Issue extends Model
{
    /** @use HasFactory<IssueFactory> */
    use HasFactory, SoftDeletes;

    public const PRIORITIES = ['lowest', 'low', 'medium', 'high', 'highest'];

    protected $fillable = [
        'project_id', 'number', 'type_id', 'status_id', 'title', 'description',
        'priority', 'reporter_id', 'assignee_id', 'parent_id', 'epic_id',
        'story_points', 'due_date', 'rank',
    ];

    protected $appends = ['key'];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'story_points' => 'integer',
            'due_date' => 'date',
            'rank' => 'decimal:10',
        ];
    }

    /** WEB-123 */
    protected function key(): Attribute
    {
        return Attribute::get(fn () => $this->project->key.'-'.$this->number);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(IssueType::class, 'type_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Issue::class, 'parent_id');
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Issue::class, 'parent_id');
    }

    public function epic(): BelongsTo
    {
        return $this->belongsTo(Issue::class, 'epic_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function activity(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest('created_at');
    }
}
