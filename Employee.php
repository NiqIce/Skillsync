<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'phone_number',
        'department',
        'position',
        'employment_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function skills()
{
    return $this->belongsToMany(Skill::class)
                ->withPivot('proficiency_level', 'last_training_date')
                ->withTimestamps();
}
}