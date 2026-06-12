<?php

namespace App\Http\Controllers;

use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class TaskController extends Controller
{

    /**
     * Display today's tasks.
     */
    public function today()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $todayTasks = $user->tasks()
            ->whereDate('due_date', $today)
            ->where('status', '!=', 'completed')
            ->get();

        $completedTodayTasks = $user->tasks()
            ->whereDate('due_date', $today)
            ->where('status', 'completed')
            ->get();

        return view('dashboard.today', compact('todayTasks', 'completedTodayTasks'));
    }

    /**
     * Display upcoming tasks grouped by day.
     */
    public function upcoming()
    {
        $user = Auth::user();
        $todayEnd = Carbon::today()->endOfDay();

        $upcomingTaskGroups = Task::with('project')
            ->when($user, fn($query) => $query->where('user_id', $user->id))
            ->whereNotNull('due_date')
            ->where('due_date', '>', $todayEnd)
            ->orderBy('due_date')
            ->get()
            ->groupBy(fn(Task $task) => $task->due_date->toDateString())
            ->map(function ($tasks, string $date) {
                $dateValue = Carbon::parse($date);

                return [
                    'date' => $dateValue,
                    'label' => $dateValue->isTomorrow()
                        ? 'TOMORROW'
                        : strtoupper($dateValue->format('D d M')),
                    'count' => $tasks->count(),
                    'tasks' => $tasks,
                ];
            })
            ->values();

        $upcomingTaskCount = $upcomingTaskGroups->sum('count');

        return view('dashboard.upcoming', compact('upcomingTaskGroups', 'upcomingTaskCount'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'due_time' => 'nullable|date_format:H:i',
            'priority' => 'required|in:LOW,MED,HIGH',
            'status' => 'nullable|in:pending,in_progress,completed',
            'notes' => 'nullable|string',
            'completion_percentage' => 'nullable|integer|min:0|max:100',
            'tags' => 'nullable',
            'project_id' => 'nullable|integer|exists:projects,id',
        ]);

        $descriptionTags = [];
        if (!empty($data['description'])) {
            preg_match_all('/#([A-Za-z0-9_-]+)/', $data['description'], $matches);
            $descriptionTags = $matches[1] ?? [];
        }

        $tags = $request->input('tags');
        if (is_string($tags)) {
            $decoded = json_decode($tags, true);
            $tags = is_array($decoded) ? $decoded : [];
        }
        if (is_array($tags)) {
            $data['tags'] = array_values(array_filter($tags, fn($tag) => is_string($tag) && $tag !== ''));
        }
        if (!empty($descriptionTags)) {
            $data['tags'] = array_values(array_unique(array_merge($data['tags'] ?? [], $descriptionTags)));
        }

        $data['user_id'] = $user?->id;

        $dueDate = $data['due_date'] ?? Carbon::today()->toDateString();
        $dueTime = $data['due_time'] ?? '00:00';
        $data['due_date'] = Carbon::parse("{$dueDate} {$dueTime}");
        unset($data['due_time']);

        if (!isset($data['status'])) {
            $data['status'] = 'pending';
        }

        if ($data['status'] === 'completed' && empty($data['completed_at'])) {
            $data['completed_at'] = Carbon::now();
        }

        $task = Task::create($data);

        ActivityLogger::log('task.created', $task, [
            'priority' => $task->priority,
            'due_date' => $task->due_date?->toDateTimeString(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['task' => $task]);
        }

        return redirect()->route('today')->with('success', 'Task created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();

        $task = Task::with('tags')
            ->when($user, fn($q) => $q->where('user_id', $user->id))
            ->findOrFail($id);

        return view('task.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = Auth::user();

        $task = Task::with('tags')
            ->when($user, fn($q) => $q->where('user_id', $user->id))
            ->findOrFail($id);

        $tags = Tag::query()->when($user, fn($q) => $q->where('user_id', $user->id))->get();

        return view('task.edit', compact('task', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();

        $task = $user->tasks()->findOrFail($id);

        if ($request->expectsJson()) {
            $data = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|nullable|string',
                'due_date' => 'sometimes|nullable|date',
                'due_time' => 'sometimes|nullable|date_format:H:i',
                'priority' => 'sometimes|nullable|in:LOW,MED,HIGH',
                'status' => 'sometimes|nullable|in:pending,in_progress,completed',
                'notes' => 'sometimes|nullable|string',
                'tags' => 'sometimes|nullable',
            ]);
        } else {
            $data = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'due_date' => 'nullable|date',
                'due_time' => 'nullable|date_format:H:i',
                'priority' => 'nullable|in:LOW,MED,HIGH',
                'status' => 'nullable|in:pending,in_progress,completed',
                'notes' => 'nullable|string',
                'completion_percentage' => 'nullable|integer|min:0|max:100',
                'tags' => 'nullable',
            ]);
        }

        $descriptionTags = [];
        if (!empty($data['description'])) {
            preg_match_all('/#([A-Za-z0-9_-]+)/', $data['description'], $matches);
            $descriptionTags = $matches[1] ?? [];
        }

        if (array_key_exists('tags', $data)) {
            $tags = $data['tags'];
            if (is_string($tags)) {
                $decoded = json_decode($tags, true);
                if (is_array($decoded)) {
                    $tags = $decoded;
                } else {
                    $tags = array_map('trim', explode(',', $tags));
                }
            }

            if (is_array($tags)) {
                $data['tags'] = array_values(array_filter($tags, fn($tag) => is_string($tag) && $tag !== ''));
            } else {
                $data['tags'] = [];
            }
        }

        if (!empty($descriptionTags)) {
            $data['tags'] = array_values(array_unique(array_merge($data['tags'] ?? [], $descriptionTags)));
        }

        if (array_key_exists('due_date', $data) || array_key_exists('due_time', $data)) {
            $currentDueDate = $task->due_date ?? Carbon::today();
            $datePart = $data['due_date'] ?? $currentDueDate->toDateString();
            $timePart = $data['due_time'] ?? $currentDueDate->format('H:i');

            if (empty($datePart)) {
                $data['due_date'] = null;
            } else {
                $data['due_date'] = Carbon::parse("{$datePart} {$timePart}");
            }

            unset($data['due_time']);
        }

        $oldStatus   = $task->status;
        $oldPriority = $task->priority;
        $oldTitle    = $task->title;

        $task->update($data);

        if ($oldStatus !== ($data['status'] ?? $oldStatus) && ($data['status'] ?? null) === 'completed') {
            $task->completed_at = $task->completed_at ?? Carbon::now();
            $task->save();

            ActivityLogger::log('task.completed', $task, [
                'old_status' => $oldStatus,
                'new_status' => 'completed',
            ]);
        } else {
            if (($data['status'] ?? null) !== 'completed' && array_key_exists('status', $data)) {
                $task->completed_at = null;
                $task->save();
            }

            // Build a diff of what changed for the update log
            $changes = [];
            if (array_key_exists('status', $data) && $oldStatus !== $data['status']) {
                $changes['status'] = ['from' => $oldStatus, 'to' => $data['status']];
            }
            if (array_key_exists('priority', $data) && $oldPriority !== $data['priority']) {
                $changes['priority'] = ['from' => $oldPriority, 'to' => $data['priority']];
            }
            if (array_key_exists('title', $data) && $oldTitle !== $data['title']) {
                $changes['title'] = ['from' => $oldTitle, 'to' => $data['title']];
            }

            ActivityLogger::log('task.updated', $task, ['changes' => $changes]);
        }

        if ($request->expectsJson()) {
            return response()->json(['task' => $task->fresh()]);
        }

        return redirect()->back()->with('success', 'Task updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();

        /** @var Task $task */
        $task = Task::query()->when($user, fn($q) => $q->where('user_id', $user->id))->findOrFail($id);

        // Snapshot the title before deletion so the log record still shows the name
        ActivityLogger::log('task.deleted', $task, [
            'priority' => $task->priority,
            'status'   => $task->status,
        ]);

        $task->delete();

        if (request()->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()->route('today')->with('success', 'Task deleted.');
    }

    /**
     * Display the settings page.
     */
    public function settings()
    {
        $user = Auth::user();
        return view('dashboard.settings', compact('user'));
    }
}

