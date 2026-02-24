<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Forum extends Model
{
    protected $table = 'forums';
    protected $primaryKey = 'id'; // pastikan id, bukan forum_id

    protected $fillable = [
        'course_id',
        'user_id',
        'title',
        'content',
    ];

    public function replies()
    {
        return $this->hasMany(Reply::class, 'forum_id', 'id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
