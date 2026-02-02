<x-layout>
    <x-navbar/>
    <main class="container">
        <section class="row mt-4">
            <article class="col-12 col-md-6">
                <h4 class="mb-5 mt-2">Facebook helps you connect and share with the people in your life.</h4>
                <img src="/media/welcome-img.png" alt="Facebook welcome image" class="img-fluid">
            </article>
            <article class="col-12 col-md-6">
                <h2>Create an account</h2>
                @include('auth.register')
                <p class="mt-3 fs-5">Do you have an account already?</p>
                <button type="button" class="btn btn-primary"><a class="dropdown-item" href="{{route('login')}}">Log in</a></button>
            </article>
        </section>
    </main>
</x-layout>