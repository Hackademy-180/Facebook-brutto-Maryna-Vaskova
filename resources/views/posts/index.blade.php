<x-layout>
    <x-navbar/>
    <main class="container">
        @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
        @endif
        <section class="row justify-content-center">
            <article class="col-12 col-md-8">
                <h1 class="my-4">All Posts</h1>
                @foreach ($posts as $post)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <h3>
                                    <a href="{{ route('posts.show', $post) }}">
                                        {{ $post->title }}
                                    </a>
                                </h3>
                            </div>
                            @auth
                            <div class=" d-flex col-12 col-md-6 justify-content-end">
                                <form action="{{ route('posts.favorite', $post) }}" method="POST">
                                    @csrf
                                    <button class="btn p-0">
                                        @if(Auth::user()->favoritePosts->contains($post->id))
                                        ❤️
                                        @else
                                        🤍
                                        @endif
                                    </button>
                                </form>
                            </div>
                            @endauth
                        </div>
                        <p>{{ $post->description }}</p>
                        
                        {{-- Image (from public/posts) --}}
                        @if($post->image)
                        <img src="/{{ $post->image }}" alt="Image of the Post" class="img-fluid rounded mx-auto d-block my-2">
                        @endif
                        
                        <p>
                            by
                            @if($post->user->profile)
                            <a href="{{ route('profiles.show', $post->user->profile) }}">
                                {{ $post->user->name }}
                            </a>
                            @else
                            <span>{{ $post->user->name }}</span>
                            @endif
                            
                            | {{ $post->created_at->format('d/m/Y') }}
                        </p>
                        <p class="text-muted mb-0">
                            <a href="{{ route('posts.show', $post) }}" class="text-secondary text-decoration-none">
                                {{ $post->comments->count() }}
                                {{ $post->comments->count() === 1 ? 'comment' : 'comments' }}
                            </a>
                        </p>
                        
                        @auth
                        @if(Auth::id() === $post->user_id)
                        <div class="mt-2 d-flex gap-3">
                            {{-- EDIT --}}
                            <a href="{{ route('posts.edit', $post) }}" class="text-primary">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            
                            {{-- DELETE --}}
                            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link p-0 text-danger"
                                onclick="return confirm('Delete this post?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                    @endif
                    @endauth
                    
                </div>
            </div>
            @endforeach
        </article>
    </section>
</main>
</x-layout>
