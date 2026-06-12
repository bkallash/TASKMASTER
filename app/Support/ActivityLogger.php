<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Log an activity event.
     *
     * @param  string  $event       e.g. 'task.created', 'project.deleted'
     * @param  Model   $subject     The Eloquent model being acted upon
     * @param  array   $metadata    Optional extra context to store as JSON
     */
    public static function log(string $event, Model $subject, array $metadata = []): ActivityLog
    {
        $userId = Auth::id();

        // Derive subject type from the model's base class name (lowercase)
        $subjectType = strtolower(class_basename($subject));

        // Resolve the title/name field generically
        $subjectTitle = $subject->title ?? $subject->name ?? null;

        return ActivityLog::create([
            'user_id'       => $userId,
            'event'         => $event,
            'subject_type'  => $subjectType,
            'subject_id'    => $subject->id ?? null,
            'subject_title' => $subjectTitle,
            'metadata'      => empty($metadata) ? null : $metadata,
        ]);
    }
}
