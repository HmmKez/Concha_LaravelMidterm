<?php

// app/Models/Post.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    protected $fillable = ['title', 'body']; // Mass assignment

    // Many-to-Many: A Post has many Tags
    public function employees()
    {
        return $this->belongsToMany(Employee::class);
    }

    // One-to-Many (example, if you add comments later)
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}


