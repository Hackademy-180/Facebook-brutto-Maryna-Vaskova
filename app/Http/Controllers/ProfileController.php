<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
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
        return view('profiles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'bio' => 'nullable|string',
        'avatar' => 'nullable|image|max:2048', 
    ]);

    $profile = new Profile();
    $profile->user_id = Auth::id();
    $profile->bio = $validated['bio'] ?? null;

    if ($request->hasFile('avatar')) {
        $path = $request->file('avatar')->store('avatars', 'public');
        $profile->avatar = $path;
    }

    $profile->save();

    return redirect()->route('profiles.show', $profile)
        ->with('success', 'Profile created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile)
    {
        $profile->load('user.posts');
    return view('profiles.show', compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile)
    {
        if ($profile->user_id !== Auth::id()) abort(403);
        return view('profiles.edit', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile)
    {
        if ($profile->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'bio' => 'nullable|string',
            'avatar' => 'nullable|string',
        ]);

        $profile->update($validated);

        return redirect()->route('profiles.show', $profile)
            ->with('success', 'Profile updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        //
    }
}
