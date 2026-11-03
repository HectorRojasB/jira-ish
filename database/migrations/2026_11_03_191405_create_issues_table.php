<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('number');                         // 123 en WEB-123
            $table->foreignId('type_id')->constrained('issue_types');
            $table->foreignId('status_id')->constrained('statuses');
            $table->string('title');
            $table->longText('description')->nullable();               // HTML de TipTap (sanitizado)
            $table->string('priority', 10)->default('medium');         // lowest | low | medium | high | highest
            $table->foreignId('reporter_id')->constrained('users');
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('issues')->nullOnDelete(); // subtareas
            $table->foreignId('epic_id')->nullable()->constrained('issues')->nullOnDelete();
            // sprint_id se agrega en la fase 2
            $table->unsignedTinyInteger('story_points')->nullable();
            $table->date('due_date')->nullable();
            $table->decimal('rank', 20, 10);                           // orden dentro de la columna
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['project_id', 'number']);
            $table->index(['project_id', 'status_id', 'rank']);        // payload del tablero
            $table->index('assignee_id');

            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->fullText(['title', 'description']);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
