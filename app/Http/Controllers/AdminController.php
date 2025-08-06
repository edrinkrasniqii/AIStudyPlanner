<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Group;
use App\Models\Task;
use App\Models\AdminInsight; // MongoDB logs

class AdminController extends Controller
{
    // Admin Dashboard
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // List all users
    public function listUsers()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // List all groups
    public function listGroups()
    {
        $groups = Group::withCount('users')->get(); // Fetch groups with user count
        return view('admin.groups.index', compact('groups'));
    }

    // Edit user form
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // Update user
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email']));

        // Log admin action
        AdminInsight::create([
            'key' => 'user_updated',
            'value' => "Admin updated user {$user->id}"
        ]);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    // Delete user
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        AdminInsight::create([
            'key' => 'user_deleted',
            'value' => "Admin deleted user {$id}"
        ]);

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    // Edit group
    public function editGroup($id)
    {
        $group = Group::with('users', 'tasks')->findOrFail($id);
        return view('admin.groups.edit', compact('group'));
    }

    // Update group
    public function updateGroup(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group = Group::findOrFail($id);
        $group->name = $request->name;
        $group->save();

        AdminInsight::create([
            'key' => 'group_updated',
            'value' => "Admin updated group {$group->id} name"
        ]);

        return redirect()->route('admin.groups')->with('success', 'Group updated successfully.');
    }

    // Delete group
    public function deleteGroup($id)
    {
        $group = Group::findOrFail($id);
        $group->delete();

        AdminInsight::create([
            'key' => 'group_deleted',
            'value' => "Admin deleted group {$id}"
        ]);

        return redirect()->route('admin.groups')->with('success', 'Group deleted successfully.');
    }

    // Remove user from group
    public function removeUserFromGroup($groupId, $userId)
    {
        $group = Group::findOrFail($groupId);
        $group->users()->detach($userId); // Many-to-many relationship

        AdminInsight::create([
            'key' => 'user_removed_from_group',
            'value' => "Admin removed user {$userId} from group {$groupId}"
        ]);

        return back()->with('success', 'User removed from group.');
    }

    // View tasks for a specific group
    public function listGroupTasks($groupId)
    {
        $group = Group::with('tasks.comments')->findOrFail($groupId);
        return view('admin.groups.tasks.index', compact('group'));
    }

    // Edit a task
    public function editTask($taskId)
    {
        $task = Task::findOrFail($taskId);
        return view('admin.groups.tasks.edit', compact('task'));
    }

    // Update a task
    public function updateTask(Request $request, $taskId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,completed'
        ]);

        $task = Task::findOrFail($taskId);
        $task->update($request->only(['title', 'description', 'due_date', 'status']));

        AdminInsight::create([
            'key' => 'task_updated',
            'value' => "Admin updated task {$task->id}"
        ]);

        return redirect()->route('admin.group.tasks', $task->group_id)
            ->with('success', 'Task updated successfully.');
    }

    // Delete a task
    public function deleteTask($taskId)
    {
        $task = Task::findOrFail($taskId);
        $groupId = $task->group_id;
        $task->delete();

        AdminInsight::create([
            'key' => 'task_deleted',
            'value' => "Admin deleted task {$taskId}"
        ]);

        return redirect()->route('admin.group.tasks', $groupId)
            ->with('success', 'Task deleted successfully.');
    }

    // View comments on a specific task
    public function viewTaskComments($groupId, $taskId)
    {
        $group = Group::findOrFail($groupId);
        $task = $group->tasks()->findOrFail($taskId);
        $comments = $task->comments()->latest()->get();

        return view('admin.groups.tasks.comments', compact('group', 'task', 'comments'));
    }

    // View admin logs
    public function viewLogs()
    {
        $logs = AdminInsight::latest()->get();
        return view('admin.logs.index', compact('logs'));
    }

    // Delete a specific comment
public function deleteComment($commentId)
{
    $comment = \App\Models\Comment::findOrFail($commentId);
    $taskId = $comment->task_id;
    $groupId = $comment->task->group_id ?? null;

    $comment->delete();

    \App\Models\AdminInsight::create([
        'key' => 'comment_deleted',
        'value' => "Admin deleted comment {$commentId} from task {$taskId}"
    ]);

    return back()->with('success', 'Comment deleted successfully.');
}

}

