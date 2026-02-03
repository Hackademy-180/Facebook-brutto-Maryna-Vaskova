<x-layout>
    <x-navbar/>
    <main class="container">
        <section class="row justify-content-center">
            <article class="col-12 col-md-8 bg-light">
                <div class="row">
                            <div class="col-12 col-md-6">
                <h3 class="my-4">{{ $post->title }}</h3>
                            </div>
                            @auth
                            <div class=" d-flex col-12 col-md-6 justify-content-end align-items-center">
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
            @auth
            <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-4">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">
                
                <textarea name="content" class="form-control mb-2" rows="3" placeholder="Write a comment..." maxlength="300" required></textarea>
                
                <p><button class="btn btn-primary btn-sm">
                    Add Comment
                </button></p>
            </form>
            @endauth
            
            <h5>Comments</h5>
            
            @foreach($comments as $comment)
            <div class="border-bottom py-2">
                
                <strong>
                    <a href="{{ route('profiles.show', $comment->user->profile) }}">
                        {{ $comment->user->name }}
                    </a>
                </strong>
                
                <small class="text-muted">
                    {{ $comment->created_at->diffForHumans() }}
                </small>
                
                <p class="mb-1">{{ $comment->content }}</p>
                
                @auth
                @if(Auth::id() === $comment->user_id)
                <div class="d-flex gap-2">
                    <a href="{{ route('comments.edit', $comment) }}" class="text-primary">
                        <i class="fa-solid fa-pen"></i>
                    </a>
                    
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-link p-0 text-danger"
                        onclick="return confirm('Delete comment?')">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
            @endif
            @endauth
            
        </div>
        @endforeach
        
    </article>
</section>
</main>

</x-layout>
