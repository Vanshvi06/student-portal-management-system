<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.83.1">
    <title>Student Portal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('img/favicon.png') }}" rel="icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">

    <!-- Custom styles for this template -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <link href="{{ asset('css/index.css') }}" rel="stylesheet">
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.2);
        }
        .header-search {
            background: #f1f5f9;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .header-search:focus {
            background: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            outline: none;
        }
    </style>
</head>

<body onscroll="HidePopup()">
    @section('header-main')
        <div class="container">
            <header class="blog-header pb-3">
                <div class="row flex-nowrap justify-content-between align-items-center">
                    <div class="col-4 pt-1 d-flex align-items-center">
                        <button class="btn p-0 border-0 me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
                            <img src="https://img.icons8.com/material-outlined/40/000000/menu--v1.png" style="width: 32px;" />
                        </button>
                        <form class="d-flex" action="{{route('home')}}" method="post">
                            <input class="w-100 form-control mx-4" type="text" name="search" id="search" placeholder="search">
                            <input class="btn btn-primary rounded-3" type="submit" value="Search">
                        </form>
                    </div>
                    <div class="col-4 text-center">
                        <a class="blog-header-logo text-dark" href="{{ route('home') }}">Student Portal</a>
                    </div>
                    <div class="col-4 d-flex justify-content-end align-items-center">
                        <a class="btn btn-outline-success me-3" href="{{ route('registration.index') }}">Register</a>
                        <a class="btn btn-outline-primary me-3" href="/login">Login</a>
                    </div>
                </div>
            </header>
        </div>
    @endsection
    @section('header-main-logged')
        <div class="container">
            @if (session()->has('approval'))
                <div class="alert alert-success" role="alert">{{ session()->get('approval') }}</div>
            @elseif (session()->has('decline'))
                <div class="alert alert-success" role="alert">{{ session()->get('decline') }}</div>
            @endif
            <header class="blog-header pb-3">
                <div class="row flex-nowrap justify-content-between align-items-center">
                    <div class="col-4 pt-1 d-flex align-items-center">
                        <button class="btn p-0 border-0 me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
                            <img src="https://img.icons8.com/material-outlined/40/000000/menu--v1.png" style="width: 32px;" />
                        </button>
                        <form class="d-flex" action="{{route('home')}}" method="post">
                            <input class="w-100 form-control mx-4" type="text" name="search" id="search" placeholder="search">
                            <input class="btn btn-primary rounded-3" type="submit" value="Search">
                        </form>
                    </div>
                    <div class="col-4 text-center">
                        <a class="blog-header-logo text-dark" href="{{ route('home') }}">Student Portal</a>
                    </div>
                    <div class="col-1 d-flex justify-content-end align-items-center position-relative">
                        <button class="bg-transparent border-0 position-relative" onclick="ShowNotification();">
                            <span class="far fa-bell fa-2x"></span>
                            @if(count($notifs) > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.4em;">
                                    {{ count($notifs) }}
                                </span>
                            @endif
                        </button>
                    </div>
                    <div class="col-2  d-flex justify-content-end align-items-center">
                        <div class="col-3 text-left align-self-center"><span class="fas fa-user-alt fa-2x"></span></div>
                        <div class="col-8">
                            <div>{{session()->get('name')}}</div>
                            <div class="text-muted" style="font-size: 14px">{{session()->get('type')}}</div>
                        </div>
                        <div class="col-1 align-self-center pe-1">
                            <button class="bg-transparent border-0" onclick="ShowProfileSec();">
                                <span class="fas fa-sort-down"></span>
                            </button>

                        </div>
                    </div>
                </div>
            </header>


            {{-- Profile Pop up Section --}}
            <div class="container shadow-lg bg-light rounded-1 fixed-top my-2" id="profile-sec" style="width: 190px; top: 66px; left:68vw;display: none;">

                <div class="d-flex m-1 hover-overlay">
                    <div class="col-2 text-left align-self-center">
                        <i class="far fa-user-circle"></i>
                    </div>
                    <div class="col-10">
                        <div>
                            @if (session()->get('uname')!==null)
                            <a href="{{route('profile.view',session()->get('uname'))}}">Profile</a>
                            @endif
                        </div>
                    </div>
                </div>
                <hr class="m-1 p-0">

                {{-- <div class="d-flex m-0 hover">
                    <div class="col-2 text-left align-self-center">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="col-10">
                        <div>
                            User Setting
                        </div>
                    </div>
                </div>
                <hr class="m-1 p-0"> --}}
{{--
                <div class="d-flex m-0 hover">
                    <div class="col-2 text-left align-self-center">
                        <i class="far fa-question-circle"></i>
                    </div>
                    <div class="col-10">
                        <div>
                            Help Center
                        </div>
                    </div>
                </div>
                <hr class="m-1 p-0"> --}}

                <div class="d-flex m-0 hover">
                    <div class="col-2 text-left align-self-center">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="col-10">
                        <div>
                            <a href="{{route('logout.index')}}">Logout</a>
                        </div>
                    </div>
                </div>

            </div>
            {{-- Notification Container --}}
            <div class="container shadow-lg bg-white rounded-3 fixed-top p-0 overflow-hidden" id="notification-sec" style="width: 350px; top: 70px; left:auto; right: 50px; display: none; z-index: 1050; border: 1px solid rgba(0,0,0,0.1);">
                <div class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Notifications</h6>
                    @if(count($notifs) > 0)
                        <span class="badge bg-primary rounded-pill">{{ count($notifs) }} New</span>
                    @endif
                </div>
                
                <div class="notification-list" style="max-height: 400px; overflow-y: auto;">
                    @forelse ($notifs as $notif)
                    <div class="p-3 border-bottom hover-bg-light transition-all" style="cursor: pointer;">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <img class="rounded-circle border" src="https://ui-avatars.com/api/?name={{ urlencode($notif->user->name ?? $notif->user->uname) }}&background=random" width="40" height="40" alt="avatar" />
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <p class="mb-1 text-sm" style="font-size: 14px;"><span class="fw-bold">{{ $notif->user->uname }}</span> {{ $notif->msg }}</p>
                                <div class="text-muted d-flex align-items-center" style="font-size: 12px">
                                    <i class="far fa-clock me-1"></i> {{ $notif->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-5 text-center text-muted">
                        <i class="far fa-bell-slash fa-3x mb-3 opacity-25"></i>
                        <p class="mb-0">No new notifications</p>
                    </div>
                    @endforelse
                </div>

                @if(count($notifs) > 0)
                <div class="p-2 text-center bg-light border-top">
                    <a href="{{ route('notifications.index') }}" class="text-decoration-none small fw-bold text-primary text-uppercase" style="font-size: 11px; letter-spacing: 1px;">View All Notifications</a>
                </div>
                @endif
            </div>
        @endsection

        @section('header-navbar')
            <div class="container border-bottom border-top py-2 bg-white sticky-top shadow-sm" style="top: 0; z-index: 1020;">
                <div class="nav-scroller">
                    <nav class="nav d-flex justify-content-between align-items-center">
                        <a class="p-2 link-dark text-decoration-none fw-600 small text-uppercase" href="{{ route('posts.view.cat', 'math') }}">Math</a>
                        <a class="p-2 link-dark text-decoration-none fw-600 small text-uppercase" href="{{ route('posts.view.cat', 'physics') }}">Physics</a>
                        <a class="p-2 link-dark text-decoration-none fw-600 small text-uppercase" href="{{ route('posts.view.cat', 'chemistry') }}">Chemistry</a>
                        <a class="p-2 link-dark text-decoration-none fw-600 small text-uppercase" href="{{ route('posts.view.cat', 'biology') }}">Biology</a>
                        <a class="p-2 link-dark text-decoration-none fw-600 small text-uppercase" href="{{ route('posts.view.cat', 'programming') }}">Programming</a>
                        <a class="p-2 link-dark text-decoration-none fw-600 small text-uppercase" href="{{ route('posts.view.cat', 'gk') }}">G.K</a>
                        <a class="p-2 link-dark text-decoration-none fw-600 small text-uppercase" href="{{ route('posts.view.cat', 'economics') }}">Economics</a>
                        <a class="p-2 link-dark text-decoration-none fw-600 small text-uppercase text-danger" href="{{ route('posts.view.cat', 'exam-prep') }}">
                            <i class="fas fa-fire-alt me-1"></i>Exam Prep
                        </a>
                    </nav>
                </div>
            </div>
        @endsection

    <!-- Offcanvas Menu -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title fw-bold" id="offcanvasMenuLabel">Student Portal Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="mb-4">
                <h6 class="text-muted text-uppercase small fw-bold mb-3">Categories</h6>
                <div class="list-group list-group-flush">
                    <a href="{{ route('posts.view.cat', 'math') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-calculator me-3 text-primary"></i> Mathematics
                    </a>
                    <a href="{{ route('posts.view.cat', 'physics') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-atom me-3 text-primary"></i> Physics
                    </a>
                    <a href="{{ route('posts.view.cat', 'chemistry') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-flask me-3 text-primary"></i> Chemistry
                    </a>
                    <a href="{{ route('posts.view.cat', 'biology') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-microscope me-3 text-primary"></i> Biology
                    </a>
                    <a href="{{ route('posts.view.cat', 'programming') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-code me-3 text-primary"></i> Programming
                    </a>
                    <a href="{{ route('posts.view.cat', 'gk') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-globe me-3 text-primary"></i> General Knowledge
                    </a>
                    <a href="{{ route('posts.view.cat', 'economics') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-chart-line me-3 text-primary"></i> Economics
                    </a>
                    <a href="{{ route('posts.view.cat', 'exam-prep') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-file-alt me-3 text-primary"></i> Exam Preparation
                    </a>
                </div>
            </div>

            <div class="mb-4 border-top pt-4">
                <h6 class="text-muted text-uppercase small fw-bold mb-3">Quick Links</h6>
                <div class="list-group list-group-flush">
                    <a href="{{ route('home') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-home me-3 text-secondary"></i> Home
                    </a>
                    <a href="{{ route('blog') }}" class="list-group-item list-group-item-action border-0 px-1 d-flex align-items-center">
                        <i class="fas fa-newspaper me-3 text-secondary"></i> All Blogs
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function ShowNotification() {
            var x = document.getElementById("notification-sec");
            if (x.style.display === "none") {
                x.style.display = "block";
            } else {
                x.style.display = "none";
            }
        }

        function ShowProfileSec() {
            var x = document.getElementById("profile-sec");
            if (x.style.display === "none") {
                x.style.display = "block";
            } else {
                x.style.display = "none";
            }
        }

        function HidePopup() {
            var x = document.getElementById("notification-sec");
            var y = document.getElementById("profile-sec");
            if (x) x.style.display = "none";
            if (y) y.style.display = "none";
        }
    </script>
</body>

</html>
