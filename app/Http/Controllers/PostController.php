<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
/**
* Display a listing of the resource.
*/
// Homepage – tutti i posts
public function index()
{
$posts = Post::orderBy('created_at', 'desc')->get();
return view('posts.index', compact('posts'));
}

/**
* Show the form for creating a new resource.
*/
// Form per creare un nuovo post
public function create()
{
return view('posts.create');
}

/**
* Store a newly created resource in storage.
*/
// Salva il nuovo post
public function store(Request $request)
{
$validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imageName = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('post-images'), $imageName);
        $imagePath = 'post-images/' . $imageName;
    }

    Post::create([
        'title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'image' => $imagePath, 
        'user_id' => Auth::id(),
    ]);

    return redirect()
        ->route('posts.index')
        ->with('success', 'Post created successfully');
}

/**
* Display the specified resource.
*/
// Mostra un singolo post (detalio)
public function show(Post $post)
{
$comments = $post->comments->sortByDesc('created_at')->take(6);

    return view('posts.show', compact('post', 'comments'));
}

/**
* Show the form for editing the specified resource.
*/
// Form per modificare un post
public function edit(Post $post)
{
if (Auth::id() !== $post->user_id) {
        abort(403);
    }

    return view('posts.edit', compact('post'));
}

/**
* Update the specified resource in storage.
*/
public function update(Request $request, Post $post)
{
    if (Auth::id() !== $post->user_id) {
        abort(403);
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    $post->title = $validated['title'];
    $post->description = $validated['description'] ?? null;

    if ($request->hasFile('image')) {
        $imageName = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('post-images'), $imageName);
        $post->image = 'post-images/' . $imageName;
    }

    $post->save();

    return redirect()
        ->route('posts.index')
        ->with('success', 'Post updated successfully');
}


/**
* Remove the specified resource from storage.
*/
// Elimina un post
public function destroy(Post $post)
{
    if (Auth::id() !== $post->user_id) {
        abort(403);
    }

    $post->delete();

    return redirect()
        ->route('posts.index')
        ->with('success', 'Post deleted successfully');
}

public function favorites()
{
    $posts = Auth::user()
    ->favoritePosts()
    ->latest()
    ->get();

    return view('posts.favorites', compact('posts'));
}
}
