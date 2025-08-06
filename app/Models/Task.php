<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Group;
use App\Models\Comment;


class Task extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'due_date',
        'status',
        'group_id',
        'assigned_user_id',
    ];

    // The group the task belongs to
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // The user who claimed the task
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    // Users who have completed the task
    public function completers()
    {
        return $this->belongsToMany(User::class)
                    ->withTimestamps()
                    ->withPivot('completed_at');
    }

    // Users assigned via the pivot table
    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'task_user')
                    ->withTimestamps()
                    ->withPivot('completed_at');
    }
    
    public function activities()
{
    return $this->hasMany(\App\Models\GroupTaskActivity::class);
}

public function comments()
{
    return $this->hasMany(Comment::class);
}

}

