<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'task_name',
        'department',
        'skill_id',
        'priority',
        'task_description',
    ];

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}