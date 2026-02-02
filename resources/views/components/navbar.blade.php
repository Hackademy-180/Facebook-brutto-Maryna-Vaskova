<nav class="navbar navbar-dark navbar-expand-lg bg-body-tertiary nav-container fs-5">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="/media/white-icon.png" alt="Facebook Logo" class="nav-logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mx-auto d-flex align-items-center gap-4 text-center">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('welcome') }}"><i class="fa-solid fa-house color-white"></i></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('posts.index') }}"><i class="fa-solid fa-newspaper"></i></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#"><i class="fa-solid fa-circle-user"></i></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#"><i class="fa-solid fa-envelope"></i></a>
        </li>


        @auth
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{ Auth::user()->name }}
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
        @if(Auth::user()->profile)
            <li>
                <a class="dropdown-item" href="{{ route('profiles.show', Auth::user()->profile) }}">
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
                <button type="submit" class="dropdown-item">
                    Logout
                </button>
            </form>
        </li>
    </ul>
</li>
@endauth




        
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-light" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>