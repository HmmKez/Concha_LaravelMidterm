<?php

// app/Models/Tag.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name','position'];

    // Reverse relationship: Tag belongs to many Posts
    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }
}
