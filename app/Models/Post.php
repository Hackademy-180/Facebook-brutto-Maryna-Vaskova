<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Post extends Model
{
protected $fillable = [
'title',
'description',
'image',
'user_id'
];

public function user()
{
return $this->belongsTo(User::class);
}

public function comments()
{
return $this->hasMany(Comment::class);
}

public function favoritedBy()
{
    return $this->belongsToMany(User::class)->withTimestamps();
}
}
