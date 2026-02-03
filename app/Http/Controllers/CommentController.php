<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'content' => 'required|string|max:300',
    ]);

    Comment::create([
        'content' => $validated['content'],
        'user_id' => Auth::id(),
        'post_id' => $request->post_id,
    ]);

    return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        abort_if(Auth::id() !== $comment->user_id, 403);

        return view('comments.edit', compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        abort_if(Auth::id() !== $comment->user_id, 403);

        $validated = $request->validate([
            'content' => 'required|string|max:300',
        ]);

        $comment->update([
            'content' => $validated['content'],
            ]);

        return redirect()
            ->route('posts.show', $comment->post_id)
            ->with('success', 'Comment updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        abort_if(Auth::id() !== $comment->user_id, 403);

        $comment->delete();

        return back()->with('success', 'Comment deleted');
    }
}
