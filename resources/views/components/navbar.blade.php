<nav class="navbar navbar-dark bg-body-tertiary nav-container fs-5">
  <div class="container-fluid d-flex align-items-center justify-content-between">

    {{-- LOGO --}}
    <a class="navbar-brand" href="{{ route('welcome') }}">
        <img src="/media/white-icon.png" alt="Facebook Logo" class="nav-logo">
    </a>

    {{-- ICONS --}}
    <ul class="navbar-nav d-flex flex-row align-items-center gap-4 icons-center">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('welcome') }}">
                <i class="fa-solid fa-house"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('posts.index') }}">
                <i class="fa-solid fa-newspaper"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa-solid fa-envelope"></i>
            </a>
        </li>
    </ul>

    {{-- RIGHT SIDE --}}
    <div class="d-flex align-items-center gap-3 navbar-right">

        {{-- SEARCH --}}
        <form class="d-flex navbar-search">
            <input class="form-control form-control-sm" type="search" placeholder="Search">
        </form>

        {{-- USER --}}
        @auth
        <div class="dropdown d-flex align-items-center gap-2">
            <a class="d-flex align-items-center gap-2 dropdown-toggle text-white text-decoration-none"
               href="#" role="button" data-bs-toggle="dropdown">

                {{-- USER NAME --}}
                <span class="navbar-username">
                    {{ Auth::user()->name }}
                </span>

                {{-- AVATAR --}}
                <img
                    src="{{ Auth::user()->profile && Auth::user()->profile->avatar
                        ? asset('storage/' . Auth::user()->profile->avatar)
                        : '/media/default-avatar.png' }}"
                    class="navbar-avatar"
                    alt="avatar">
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
                @if(Auth::user()->profile)
                    <li>
                        <a class="dropdown-item"
                           href="{{ route('profiles.show', Auth::user()->profile) }}">
                            My Profile
                        </a>
                    </li>
                @else
                    <li>
                        <a class="dropdown-item" href="{{ route('profiles.create') }}">
                            Create Profile
                        </a>
                    </li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
        @endauth

    </div>
  </div>
</nav>
