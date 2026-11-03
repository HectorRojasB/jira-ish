<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Columnas del tablero
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name', 50);
            $table->string('category', 20)->default('todo'); // todo | in_progress | done
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('color', 7)->nullable();           // #RRGGBB
            $table->timestamps();

            $table->unique(['project_id', 'name']);
            $table->index(['project_id', 'position']);
        });

        Schema::create('issue_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name', 30);                // Epic, Story, Task, Bug, Subtask
            $table->string('icon', 30)->nullable();
            $table->string('color', 7)->nullable();
            $table->boolean('is_subtask')->default(false);
            $table->timestamps();

            $table->unique(['project_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issue_types');
        Schema::dropIfExists('statuses');
    }
};
