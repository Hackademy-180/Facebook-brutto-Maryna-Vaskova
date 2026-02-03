<x-layout>
    <x-navbar/>

    <main class="container">
        <h1 class="my-4 text-center">My Favorite Posts</h1>

        @if($posts->count())
            @foreach($posts as $post)
                <div class="card mb-3">
                    <div class="card-body">
                        <h3>
                            <a href="{{ route('posts.show', $post) }}">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <p>{{ $post->description }}</p>

                        @if($post->image)
                            <img src="/{{ $post->image }}"
                                 class="img-fluid rounded my-2"
                                 alt="Post image">
                        @endif

                        <p>
                            by
                            <a href="{{ route('profiles.show', $post->user->profile) }}">
                                {{ $post->user->name }}
                            </a>
                            | {{ $post->created_at->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
            @endforeach
        @else
            <p class="text-center text-muted">
                You have no favorite posts yet.
            </p>
        @endif
    </main>
</x-layout>
