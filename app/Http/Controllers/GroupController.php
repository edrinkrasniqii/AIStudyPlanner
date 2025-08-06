<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Task;

class GroupController extends Controller
{
    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group = Group::create([
            'name' => $request->name,
            'code' => strtoupper(Str::random(6)), // e.g., ABC123
        ]);

        // Attach current user to the group
        $group->users()->attach(auth()->id());

        return redirect()->route('groups.create')->with('success', 'Group created!');
    }

    public function joinForm()
{
    return view('groups.join');
}

public function join(Request $request)
{
    $request->validate([
        'code' => 'required|string|exists:groups,code',
    ]);

    $group = \App\Models\Group::where('code', $request->code)->first();

    if (!$group->users->contains(auth()->id())) {
        $group->users()->attach(auth()->id());
    }

    return redirect()->route('groups.join.form')->with('success', 'You joined the group: ' . $group->name);
}

public function index()
{
    $groups = auth()->user()->groups()->with('users')->get();

    return view('groups.index', compact('groups'));
}

public function tasks(Group $group)
{
    // Ensure the authenticated user is a member of this group
    if (! $group->users->contains(auth()->id())) {
        abort(403);
    }
      // Eager-load users and only their task IDs in this group
    $group->load([
        'users' => function ($query) {
            $query->select('users.id', 'users.name');
        },
        'users.tasks' => function ($query) use ($group) {
            $query->where('group_id', $group->id)->select('tasks.id');
        },
    ]);

     // Load tasks with their relations
    $tasks = $group->tasks()
              ->with(['assignedUsers', 'completers', 'assignee','activities.user'])
              ->orderBy('due_date')
              ->get();


    return view('groups.tasks', compact('group', 'tasks'));
}
public function createTask(Group $group)
{
    if (! $group->users->contains(auth()->id())) {
        abort(403);
    }

    return view('groups.create-task', compact('group'));
}

public function storeTask(Request $request, Group $group)
{
    if (! $group->users->contains(auth()->id())) {
        abort(403);
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date' => 'nullable|date',
    ]);

    \App\Models\Task::create([
        'user_id' => auth()->id(),      // the creator
        'group_id' => $group->id,       // group-linked
        'title' => $request->title,
        'description' => $request->description,
        'due_date' => $request->due_date,
        'status' => 'pending',
    ]);

    return redirect()->route('groups.tasks', $group)->with('success', 'Group task created!');
}


}
