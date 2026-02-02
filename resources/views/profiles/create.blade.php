
<x-layout>
    <x-navbar/>
    <main class="container mt-4">
        <h1>Create Profile</h1>

        <form method="POST" action="{{ route('profiles.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="bio" class="form-label">Bio</label>
                <textarea name="bio" id="bio" class="form-control" rows="4">{{ old('bio') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="avatar" class="form-label">Avatar</label>
                <input type="file" name="avatar" id="avatar" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Create Profile</button>
        </form>
    </main>
</x-layout>

