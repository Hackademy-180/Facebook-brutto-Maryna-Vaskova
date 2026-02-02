<x-layout>
    <x-navbar/>

    <div class="container mt-4">
        <h2>Edit Post</h2>

        <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $post->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="5">{{ old('description', $post->description) }}</textarea>
            </div>

            @if($post->image)
                <div class="mb-3">
                    <img src="/{{ $post->image }}" class="img-fluid mb-2">
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">New image (optional)</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</x-layout>
