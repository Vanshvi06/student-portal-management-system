@include('header')
@if (session()->get('uname') !== null)
    @yield('header-main-logged')
@else
    @yield('header-main')
@endif

@yield('header-navbar')

<style>
    .blog-hero {
        height: 500px;
        background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('img/blog_hero.png') }}');
        background-size: cover;
        background-position: center;
        border-radius: 24px;
        display: flex;
        align-items: center;
        padding: 60px;
        margin-bottom: 50px;
        color: white;
    }
    .blog-hero-content {
        max-width: 600px;
        animation: fadeInUp 1s ease-out;
    }
    .blog-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none !important;
        border-radius: 20px !important;
        background: white;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .blog-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    .blog-card-img-wrapper {
        height: 220px;
        overflow: hidden;
        position: relative;
    }
    .blog-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    .blog-card:hover .blog-card-img {
        transform: scale(1.1);
    }
    .blog-category-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(5px);
        color: #000;
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .blog-card-body {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .blog-title {
        font-size: 1.4rem;
        font-weight: 800;
        line-height: 1.3;
        margin-bottom: 15px;
        color: #1a1a1a;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .blog-excerpt {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 25px;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .blog-footer {
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .author-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .author-img {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .blog-nav-btn {
        background: white;
        border: 2px solid #6366f1;
        color: #6366f1;
        font-weight: 700;
        border-radius: 100px;
        padding: 10px 30px;
        transition: all 0.2s;
    }
    .blog-nav-btn:hover, .blog-nav-btn.active {
        background: #6366f1;
        color: white;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<main class="container py-5">
    <!-- Modern Hero Section -->
    <div class="blog-hero shadow-lg">
        <div class="blog-hero-content">
            <span class="badge bg-primary px-3 py-2 rounded-pill mb-3 fw-bold">FEATURED ARTICLE</span>
            <h1 class="display-3 fw-bold mb-4">Navigating the Future of Digital Education</h1>
            <p class="lead mb-5 opacity-90">Discover insights, trends, and expert perspectives on how technology is revolutionizing the way we learn, share, and collaborate in the modern era.</p>
            <a href="{{ route('posts.view.all') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow">Start Exploring</a>
        </div>
    </div>

    <!-- Navigation Toggle -->
    <div class="d-flex justify-content-center mb-5 mt-5">
        <div class="p-1 bg-light rounded-pill shadow-sm border">
            <a href="{{route('home')}}" class="btn btn-light rounded-pill px-4 fw-bold">Trending Questions</a>
            <a href="{{route('blog')}}" class="btn btn-primary rounded-pill px-4 fw-bold">Knowledge Hub</a>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-lg-8">
            <h3 class="fw-800 mb-4 d-flex align-items-center">
                <i class="fas fa-bolt text-warning me-3"></i> The Knowledge Hub
            </h3>
            
            <div class="row g-4">
                @foreach ($posts as $post)
                    <div class="col-md-6 mb-2">
                        <div class="blog-card shadow-sm">
                            <div class="blog-card-img-wrapper">
                                <span class="blog-category-badge shadow-sm">{{ $post->category->name }}</span>
                                <img src="{{ $post->image ? asset('uploaded/images/posts/' . $post->image) : asset('img/blog_hero.png') }}" 
                                     class="blog-card-img" alt="{{ $post->title }}">
                            </div>
                            <div class="blog-card-body">
                                <h4 class="blog-title">
                                    <a href="{{ route('posts.view.single', [$post->category->name, $post->id]) }}" class="text-dark text-decoration-none hover-primary">
                                        {{ $post->title }}
                                    </a>
                                </h4>
                                <p class="blog-excerpt">
                                    {{ \Illuminate\Support\Str::limit($post->pbody, 120, '...') }}
                                </p>
                                <div class="blog-footer">
                                    <div class="author-info">
                                        <div class="author-img">
                                            <i class="fas fa-user-circle text-muted"></i>
                                        </div>
                                        <div class="small fw-bold">
                                            <a href="{{ route('profile.view', $post->user->uname) }}" class="text-dark text-decoration-none">
                                                {{ $post->user->uname }}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="small text-muted">
                                        {{ $post->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $posts->links() }}
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="position-sticky" style="top: 100px;">
                <div class="card border-0 shadow-sm rounded-4 mb-4 p-4 text-center bg-gradient-primary text-white" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                    <h4 class="fw-bold mb-3">Newsletter</h4>
                    <p class="small mb-4 opacity-90">Get curated educational content and top posts sent directly to your inbox.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="email" name="email" class="form-control border-0 rounded-start-pill py-3 px-4" placeholder="Email address" required>
                            <button type="submit" class="btn btn-dark rounded-end-pill px-4">JOIN</button>
                        </div>
                    </form>
                    @if (session('msg'))
                        <div class="alert alert-success mt-2 py-1 small rounded-pill">{{ session('msg') }}</div>
                    @endif
                    @error('email')
                        <div class="alert alert-danger mt-2 py-1 small rounded-pill">{{ $message }}</div>
                    @enderror
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
                    <h5 class="fw-bold mb-4">Discover Topics</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @php
                            $allCats = \App\Models\Category::all()->take(10);
                        @endphp
                        @foreach($allCats as $cat)
                            <a href="{{ route('posts.view.cat', $cat->name) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 border-light-subtle text-dark small fw-bold">
                                #{{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @if(session()->has('uname'))
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                    <h5 class="fw-bold mb-3">Share Your Voice</h5>
                    <p class="text-muted small mb-4">Have an interesting insight or story to share? Write your own article today.</p>
                    <a href="{{ route('posts.create.view') }}" class="btn btn-primary rounded-pill fw-bold w-100 py-3 shadow-sm">
                        <i class="fas fa-edit me-2"></i> Write an Article
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</main>

@include('footer')
