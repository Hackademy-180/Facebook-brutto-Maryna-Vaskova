<x-layout>
    <x-navbar/>
    <h1>Create Post</h1>
    <main class="container">
        <section class="row align-items-center">
            <article class="col-12 col-md-8">
                <form method="POST" enctype="multipart/form-data" action="{{route('posts.store')}}">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" aria-describedby="emailHelp" name="title">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="description" cols="30" rows="10"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" aria-describedby="emailHelp" name="image">
                    </div>

                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </article>
        </section>
    </main>
</x-layout>