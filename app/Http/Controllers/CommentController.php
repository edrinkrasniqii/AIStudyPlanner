<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
   public function store(Request $request)
{
    $request->validate([
        'task_id' => 'required|exists:tasks,id',
        'body' => 'required|string|max:1000',
        'parent_id' => 'nullable|exists:comments,id',
    ]);

    Comment::create([
        'task_id' => $request->task_id,
        'user_id' => auth()->id(),
        'body' => $request->body,
        'parent_id' => $request->parent_id, // can be null or another comment's ID
    ]);

    return back()->with('success', 'Comment posted!');
}

}

