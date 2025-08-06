<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Task;
use App\Models\Comment;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function groups()
{
    return $this->belongsToMany(Group::class);
}

public function completedTasks()
{
    return $this->belongsToMany(Task::class)->withTimestamps()->withPivot('completed_at');
}

public function assignedTasks()
{
    return $this->belongsToMany(Task::class, 'task_user')->withTimestamps()->withPivot('completed_at');
}

public function tasks()
{
    return $this->belongsToMany(Task::class)->withPivot('completed_at')->withTimestamps();
}

public function comments()
{
    return $this->hasMany(Comment::class);
}

}
