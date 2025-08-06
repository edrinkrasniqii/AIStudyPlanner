<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GroupTaskActivity;
use App\Models\StudyLog;

class TaskController extends Controller
{
    // Show all tasks for the logged-in user
    public function index(Request $request)
    {
        $query = Task::query()
            ->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Load group relationship so we can access $task->group->name in views
        $tasks = $query->with('group')
            ->orderBy('due_date')
            ->paginate(5); // show 5 per page

        return view('tasks.index', compact('tasks'));
    }

    // Show form to create a task
    public function create()
    {
        $groups = auth()->user()->groups;
        return view('tasks.create', compact('groups'));
    }

    // Store new task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'due_date' => 'nullable|date',
            'group_id' => 'nullable|exists:groups,id', // allow optional group assignment
        ]);

        $task = Task::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'group_id' => $request->group_id,
            'assigned_user_id' => $request->group_id ? Auth::id() : null,
            'status' => 'pending',
        ]);

        // Log creation activity
        if ($task->group_id) {
            GroupTaskActivity::create([
                'task_id' => $task->id,
                'user_id' => auth()->id(),
                'action' => 'created',
            ]);
        }

        return redirect()->route('tasks.index')->with('success', 'Task created!');
    }

    // Show form to edit a task
    public function edit(Task $task)
    {
        $this->authorizeTask($task);

        if ($task->group_id) {
            return view('groups.edit-task', compact('task'));
        }

        // ✅ Pass groups for personal tasks
        $groups = auth()->user()->groups;
        return view('tasks.edit', compact('task', 'groups'));
    }

    // Update task
    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'due_date' => 'nullable|date',
            'group_id' => 'nullable|exists:groups,id', // allow group reassignment
        ]);

        $task->update($request->all());

        // Log update activity
        if ($task->group_id) {
            GroupTaskActivity::create([
                'task_id' => $task->id,
                'user_id' => auth()->id(),
                'action' => 'updated',
            ]);
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }

    // Delete task
    public function destroy(Task $task)
    {
        $this->authorizeTask($task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }

    // Security: ensure user owns the task
    private function authorizeTask(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
    }

    // Toggle completion status of individual task
    public function toggle(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $task->status = $task->status === 'completed' ? 'pending' : 'completed';
        $task->save();

        // Log to study_logs ONLY when marking as completed
        if ($task->status === 'completed') {
            StudyLog::create([
                'user_id' => auth()->id(),
                'task_id' => $task->id,
                'completed_at' => now(),
            ]);
        }

        return redirect()->route('tasks.index')->with('success', 'Task marked as ' . $task->status . '!');
    }

    // View task completion progress chart
    public function progress()
    {
        $completedTasks = Task::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->selectRaw('DATE(updated_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = $completedTasks->pluck('date');
        $counts = $completedTasks->pluck('count');

        return view('tasks.progress', compact('dates', 'counts'));
    }

    // Assign group task to current user (no duplication)
    public function claim(Task $task)
    {
        if (! $task->group || ! $task->group->users->contains(auth()->id())) {
            abort(403);
        }

        if ($task->assigned_user_id) {
            return back()->with('error', 'This task has already been claimed.');
        }

        $task->assigned_user_id = auth()->id();
        $task->save();

        GroupTaskActivity::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'action' => 'claimed',
        ]);

        return back()->with('success', 'Task successfully assigned to you!');
    }

    // Mark task as completed by current user
    public function complete(Task $task)
    {
        $user = auth()->user();

        if ($task->group) {
            if (! $task->group->users->contains($user->id)) {
                abort(403);
            }

            if (! $task->completers->contains($user->id)) {
                $task->completers()->attach($user->id, ['completed_at' => now()]);
            }

            if ($task->assigned_user_id === $user->id) {
                $task->status = 'completed';
                $task->save();
            }

        } else {
            if ($task->user_id !== $user->id) {
                abort(403);
            }

            $task->status = 'completed';
            $task->save();
        }

        StudyLog::create([
            'user_id'     => $user->id,
            'task_id'     => $task->id,
            'completed_at'=> now(),
        ]);

        return back()->with('success', 'Task marked as completed!');
    }
}
