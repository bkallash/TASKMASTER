<?php

namespace App\Http\Controllers;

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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $tags = $user
            ? $user->tasks()->pluck('tags')->filter()->flatten()->unique()->values()
            : collect();

        return view('dashboard.task.create', compact('tags'));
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

        if ($request->expectsJson()) {
            return response()->json(['task' => $task]);
        }

        return redirect()->route('dashboard')->with('success', 'Task created.');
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
                'status' => 'required|in:pending,in_progress,completed',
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
                'tags' => 'nullable|array',
                'tags.*' => 'integer|exists:tags,id',
            ]);
        }

        $descriptionTags = [];
        if (!empty($data['description'])) {
            preg_match_all('/#([A-Za-z0-9_-]+)/', $data['description'], $matches);
            $descriptionTags = $matches[1] ?? [];
        }

        if (!empty($descriptionTags)) {
            if (isset($data['tags']) && is_array($data['tags'])) {
                $data['tags'] = array_values(array_unique(array_merge($data['tags'], $descriptionTags)));
            } else {
                $data['tags'] = array_values(array_unique($descriptionTags));
            }
        }

        $oldStatus = $task->status;

        $task->update($data);

        if (isset($data['tags'])) {
            $task->tags()->sync($data['tags']);
        }

        if ($oldStatus !== ($data['status'] ?? $oldStatus) && ($data['status'] ?? null) === 'completed') {
            $task->completed_at = $task->completed_at ?? Carbon::now();
            $task->save();
        }

        if ($request->expectsJson()) {
            return response()->json(['task' => $task]);
        }

        return redirect()->route('tasks.show', $task->id)->with('success', 'Task updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();

        $task = Task::when($user, fn($q) => $q->where('user_id', $user->id))->findOrFail($id);

        $task->tags()->detach();
        $task->delete();

        return redirect()->route('dashboard')->with('success', 'Task deleted.');
    }
}
