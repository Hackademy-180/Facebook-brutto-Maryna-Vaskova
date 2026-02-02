<x-layout>
    <x-navbar/>
    @if(session('success'))
    <div class="alert alert-success text-center">
        {{ session('success') }}
    </div>
    @endif
    <h1 class="text-center mt-3">All Posts</h1>
    
    @foreach ($posts as $post)
    <div class="card mb-3">
        <div class="card-body">
            <h3>
                <a href="{{ route('posts.show', $post) }}">
                    {{ $post->title }}
                </a>
            </h3>
            
            <p>{{ $post->description }}</p>
            
            {{-- Image (from public/posts) --}}
            @if($post->image)
            <img src="/{{ $post->image }}" alt="Image of the Post" class="img-fluid my-2">
            @endif
            
            <small>
                by
                <a href="#">
                    {{ $post->user->name }}
                </a>
                | {{ $post->created_at->format('d/m/Y') }}
            </small>
        </div>
    </div>
    @endforeach
</x-layout>
