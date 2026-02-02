<x-layout>
    <x-navbar/>
    <h1>Edit profile</h1>

    <form method="POST" action="{{ route('profiles.update', $profile) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Bio</label>
            <textarea name="bio" class="form-control">{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <button class="btn btn-success">Save</button>
    </form>
</x-layout>
