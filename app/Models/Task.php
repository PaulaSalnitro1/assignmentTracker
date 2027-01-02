<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    //Enable Mass Assignment
    protected $fillable = ['assignment_id', 'title', 'is_completed'];

    protected $casts = ['is_completed' => 'boolean'];
}
