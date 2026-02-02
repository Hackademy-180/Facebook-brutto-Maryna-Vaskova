<x-layout>
    <x-navbar/>
    <main class="container mt-4">
        <!-- Ім'я користувача -->
        <h1 class="mb-3">{{ $profile->user->name }}</h1>

        <!-- Avatar -->
        @if($profile->avatar)
            <img src="{{ asset('storage/' . $profile->avatar) }}" 
                 class="rounded-circle mb-3" width="100" height="100" alt="Avatar">
        @endif

        <!-- Bio -->
        <p>{{ $profile->bio }}</p>

        <!-- Кнопки редагування профілю та створення поста -->
        @auth
            @if(Auth::id() === $profile->user_id)
                <a href="{{ route('profiles.edit', $profile) }}" class="btn btn-primary mb-2">Edit Profile</a>
                <a href="{{ route('posts.create') }}" class="btn btn-success mb-2">Create Post</a>
            @endif
        @endauth

        <!-- Пости користувача -->
        <h3 class="mt-4">Posts by {{ $profile->user->name }}</h3>

        @if($profile->user->posts && $profile->user->posts->count())
            <ul class="list-group mt-2">
                @foreach($profile->user->posts as $post)
                    <li class="list-group-item">
                        <h5>
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h5>

                        @if($post->description)
                            <p>{{ $post->description }}</p>
                        @endif

                        @if($post->image)
                            <img src="{{ Storage::url($post->image) }}" class="img-fluid my-2" alt="Post Image">
                        @endif

                        <small class="text-muted">
                            Created at {{ $post->created_at->format('d/m/Y') }}
                        </small>
                    </li>
                @endforeach
            </ul>
        @else
            <p>No posts yet.</p>
        @endif
    </main>
</x-layout>
