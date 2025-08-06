<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class AdminInsight extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'admin_insights';

    protected $fillable = ['key', 'value'];
}