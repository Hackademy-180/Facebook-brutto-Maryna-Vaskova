<x-layout>
<x-navbar/>

<div class="container mt-4">
    <h3>Edit Comment</h3>

    <form method="POST" action="{{ route('comments.update', $comment) }}">
        @csrf
        @method('PUT')

        <textarea name="content" class="form-control mb-2" rows="4">{{ $comment->content }}</textarea>

        <button class="btn btn-primary">Update</button>
    </form>
</div>

</x-layout>
