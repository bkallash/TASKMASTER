<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // The event identifier: task.created, task.updated, task.completed, task.deleted,
            //                        project.created, project.updated, project.deleted
            $table->string('event');

            // Subject type: 'task' or 'project'
            $table->string('subject_type');

            // Subject ID (nullable — may be null for deleted records where we only keep the snapshot)
            $table->unsignedBigInteger('subject_id')->nullable();

            // Snapshot of the subject title at the time of the event (persists after deletion)
            $table->string('subject_title')->nullable();

            // Additional context: e.g. { "old_status": "pending", "new_status": "completed" }
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['user_id', 'event']);
            $table->index(['user_id', 'subject_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
