<?php

namespace App\Actions\Issues;

use App\Models\Issue;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateIssue
{
    /** Separación entre ranks al agregar al final de una columna. */
    public const RANK_STEP = 1024;

    /**
     * Crea un issue con número consecutivo por proyecto (WEB-1, WEB-2...).
     * El lockForUpdate sobre el proyecto evita que dos requests simultáneos
     * obtengan el mismo número.
     */
    public function handle(Project $project, User $reporter, array $data): Issue
    {
        return DB::transaction(function () use ($project, $reporter, $data) {
            $project = Project::whereKey($project->id)->lockForUpdate()->firstOrFail();

            $number = $project->issue_counter + 1;
            $project->forceFill(['issue_counter' => $number])->save();

            $statusId = $data['status_id'] ?? $project->statuses()->value('id');

            // Al final de la columna destino
            $lastRank = Issue::where('project_id', $project->id)
                ->where('status_id', $statusId)
                ->max('rank');

            $issue = Issue::create([
                ...$data,
                'project_id' => $project->id,
                'number' => $number,
                'status_id' => $statusId,
                'reporter_id' => $reporter->id,
                'rank' => ($lastRank ?? 0) + self::RANK_STEP,
            ]);

            $issue->activity()->create([
                'user_id' => $reporter->id,
                'event' => 'created',
            ]);

            return $issue->setRelation('project', $project);
        });
    }
}
