<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'skill_name',
        'skill_category',
        'skill_description',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function employees()
{
    return $this->belongsToMany(Employee::class)
                ->withPivot('proficiency_level', 'last_training_date')
                ->withTimestamps();
}
}