@include('header')
@if (session()->get('uname') !== null)
    @yield('header-main-logged')
@else
    @yield('header-main')
@endif

@yield('header-navbar')

<main class="container mt-4">
    <!-- Modern Hero Section -->
    <div class="hero-section" style="background-image: url('{{ asset('img/modern_hero.png') }}')">
        <div class="hero-overlay d-flex flex-column justify-content-center align-items-start">
            <h1 class="display-3 fw-bold mb-3">Learn Faster, Together.</h1>
            <p class="lead mb-4 opacity-90" style="max-width: 600px;">The biggest online learning platform helping students excel in their academic journey through collaboration and expert guidance.</p>
            <div class="d-flex gap-3">
                <a href="#questions" class="btn btn-primary btn-lg">Explore questions</a>
                <a href="{{ route('posts.view.all') }}" class="btn btn-outline-light btn-lg border-2">Recent blogs</a>
            </div>
        </div>
    </div>

    <!-- Quick Category Selection -->
    <div class="mb-5">
        <h5 class="fw-bold mb-3"><i class="fas fa-tags me-2 text-primary"></i>Popular Topics</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('posts.view.cat', 'math') }}" class="chip text-decoration-none">Mathematics</a>
            <a href="{{ route('posts.view.cat', 'physics') }}" class="chip text-decoration-none">Physics</a>
            <a href="{{ route('posts.view.cat', 'programming') }}" class="chip text-decoration-none">Programming</a>
            <a href="{{ route('posts.view.cat', 'gk') }}" class="chip text-decoration-none">General Knowledge</a>
            <a href="{{ route('posts.view.cat', 'economics') }}" class="chip text-decoration-none">Economics</a>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-md-8" id="questions">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Trending Questions</h3>
                <div class="btn-group btn-group-sm p-1 bg-white rounded-pill shadow-sm border">
                    <a href="{{ route('home') }}" class="btn btn-primary rounded-pill active">Questions</a>
                    <a href="{{ route('blog') }}" class="btn rounded-pill border-0">Blogs</a>
                </div>
            </div>

            <div class="posts">
                @foreach ($posts as $post)
                    <div class="index-single-post mb-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="category-badge">{{ $post->category->name }}</span>
                            <small class="text-muted"><i class="far fa-clock me-1"></i>{{ $post->created_at->diffForHumans() }}</small>
                        </div>
                        <h4 class="fw-bold mb-2">
                            <a href="{{ route('posts.view.single', [$post->category->name, $post->id]) }}" class="text-dark text-decoration-none hover-primary">
                                {{ $post->title }}
                            </a>
                        </h4>
                        @if ($post->image)
                            <div class="mb-3">
                                <img src="{{ asset('uploaded/images/posts/' . $post->image) }}" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;" alt="{{ $post->title }}">
                            </div>
                        @endif
                        <p class="text-muted mb-3">
                            {{ \Illuminate\Support\Str::limit($post->pbody, 180, '...') }}
                        </p>
                        
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                            <div class="d-flex align-items-center">
                                <span class="fas fa-user-circle fa-lg text-secondary me-2"></span>
                                <a href="{{ route('profile.view', $post->user->uname) }}" class="fw-600 text-dark small text-decoration-none">
                                    {{ $post->user->uname }}
                                </a>
                            </div>
                            <div class="d-flex gap-3 text-muted small">
                                <span><i class="fas fa-arrow-up me-1 text-primary"></i>{{ count($post->upvotes) }}</span>
                                <span><i class="fas fa-comment me-1"></i>{{ count($post->comments) }}</span>
                                <span><i class="fas fa-eye me-1"></i>{{ $post->views }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-4 mb-5">
                <a class="btn btn-outline-primary px-5 rounded-pill fw-bold" href="{{ route('posts.view.all') }}">
                    Load more questions
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="position-sticky" style="top: 100px;">
                <div class="sidebar-box">
                    <h4>About Portal</h4>
                    <p class="text-muted mb-0 small">A vibrant community of learners and educators. Share knowledge, ask questions, and grow together in the digital age of education.</p>
                </div>

                <div class="sidebar-box">
                    <h4>Top Categories</h4>
                    <ul class="list-unstyled sidebar-list mb-0">
                        <li><a href="{{ route('posts.view.cat', 'math') }}"><i class="fas fa-plus small me-2"></i>Mathematics</a></li>
                        <li><a href="{{ route('posts.view.cat', 'physics') }}"><i class="fas fa-plus small me-2"></i>Physics</a></li>
                        <li><a href="{{ route('posts.view.cat', 'programming') }}"><i class="fas fa-plus small me-2"></i>Programming</a></li>
                        <li><a href="{{ route('posts.view.cat', 'economics') }}"><i class="fas fa-plus small me-2"></i>Economics</a></li>
                    </ul>
                </div>

                <div class="sidebar-box bg-primary text-white border-0">
                    <h4 class="text-white border-white">Newsletter</h4>
                    <p class="small opacity-90">Get the best questions and articles delivered to your inbox weekly.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST">
                        @csrf
                        <div class="input-group mt-3">
                            <input type="email" name="email" class="form-control border-0" placeholder="Your email" required>
                            <button type="submit" class="btn btn-dark">Join</button>
                        </div>
                    </form>
                    @if (session('msg'))
                        <div class="alert alert-success mt-2 py-1 small">{{ session('msg') }}</div>
                    @endif
                    @error('email')
                        <div class="alert alert-danger mt-2 py-1 small">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</main>
@include('footer')


