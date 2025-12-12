<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'due_date', 'priority', 'status'
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function user()
    {
    return $this->belongsTo(\App\Models\User::class);
    }

   

}
