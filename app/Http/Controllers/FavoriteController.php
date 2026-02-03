<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Post $post)
    {
        Auth::user()->favoritePosts()->toggle($post->id);
        return back();
    }
}
