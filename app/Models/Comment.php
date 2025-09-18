<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['post_id', 'author', 'body'];

    // Reverse relation: comment belongs to a post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
