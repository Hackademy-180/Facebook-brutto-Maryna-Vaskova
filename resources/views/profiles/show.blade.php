<x-layout>
    <x-navbar/>
    <main class="container mt-4">
        <!-- Nome -->
        <h1 class="mb-3">{{ $profile->user->name }}</h1>
        
        <!-- Avatar -->
        <img
        src="{{ $profile->avatar
        ? asset('storage/' . $profile->avatar)
        : asset('media/default-avatar.png') }}"
        class="rounded-circle mb-3"
        width="100"
        height="100"
        alt="Avatar">
        
        
        <!-- Bio -->
        <p>{{ $profile->bio }}</p>
        
        <!-- Bottoni edit e create profilo -->
        @auth
        @if(Auth::id() === $profile->user_id)
        <a href="{{ route('profiles.edit', $profile) }}" class="btn btn-primary mb-2">Edit Profile</a>
        <a href="{{ route('posts.create') }}" class="btn btn-success mb-2">Create Post</a>
        <a href="{{ route('posts.favorites') }}"class="btn btn-outline-secondary mb-2">My Favorites</a>
        @endif
        @endauth
        <section class="row justify-content-center">
            <article class="col-12 col-md-8">
                <!-- User p osts -->
                <h3 class="mt-4">Posts by {{ $profile->user->name }}</h3>
                
                @if($profile->user->posts && $profile->user->posts->count())
                <ul class="list-group mt-2">
                    @foreach($profile->user->posts as $post)
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-12 col-md-6">
                        <h5>{{ $post->title }}</h5>
                    </h5>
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
                    
                    @if($post->description)
                    <p>{{ $post->description }}</p>
                    @endif
                    
                    @if($post->image)
                    <img src="/{{ $post->image }}" class="img-fluid rounded mx-auto d-block my-2" alt="Post Image">
                    @endif
                    
                    <p class="text-muted mt-3">
                        Created at {{ $post->created_at->format('d/m/Y') }}
                    </p>
                    {{-- comments --}}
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
                
            </li>
            @endforeach
        </ul>
        @else
        <p>No posts yet.</p>
        @endif
    </article>
</section>
</main>
</x-layout>
