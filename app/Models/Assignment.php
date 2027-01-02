<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    //Enable Mass Assignment
    protected $fillable = ['subject_id', 'title', 'slug', 'description', 'due_date', 'status'];

    protected $casts = ['due_date' => 'date'];
}
