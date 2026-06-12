<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'event', 'subject_type', 'subject_id', 'subject_title', 'metadata'])]
class ActivityLog extends Model
{
    use HasFactory;

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata'   => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns this log entry.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Return a human-readable label for the event.
     */
    public function getEventLabelAttribute(): string
    {
        return match ($this->event) {
            'task.created'    => 'Task Created',
            'task.updated'    => 'Task Updated',
            'task.completed'  => 'Task Completed',
            'task.deleted'    => 'Task Deleted',
            'project.created' => 'Project Created',
            'project.updated' => 'Project Updated',
            'project.deleted' => 'Project Deleted',
            default           => ucwords(str_replace(['.', '_'], ' ', $this->event)),
        };
    }

    /**
     * Return the colour class associated with this event for UI badges.
     */
    public function getEventColorAttribute(): string
    {
        return match ($this->event) {
            'task.created', 'project.created'   => 'green',
            'task.completed'                     => 'cyan',
            'task.updated', 'project.updated'    => 'blue',
            'task.deleted', 'project.deleted'    => 'red',
            default                              => 'purple',
        };
    }

    /**
     * Return a Material Symbols icon name for the event.
     */
    public function getEventIconAttribute(): string
    {
        return match ($this->event) {
            'task.created'    => 'add_task',
            'task.updated'    => 'edit',
            'task.completed'  => 'task_alt',
            'task.deleted'    => 'delete',
            'project.created' => 'create_new_folder',
            'project.updated' => 'drive_file_rename_outline',
            'project.deleted' => 'folder_delete',
            default           => 'info',
        };
    }
}
