<?php

// app/Models/Tag.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name'];

    // Reverse relationship: Tag belongs to many Posts
    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }
}
