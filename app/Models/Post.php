<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Cho phép insert dữ liệu vào các cột này
    protected $fillable = ['user_id', 'content', 'image_path'];

    // 1 Bài viết thuộc về 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 1 Bài viết có nhiều Comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // 1 Bài viết có nhiều Likes
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}