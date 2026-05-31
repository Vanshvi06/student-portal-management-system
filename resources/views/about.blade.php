@include('header')
@if (session()->get('uname') !== null)
    @yield('header-main-logged')
@else
    @yield('header-main')
@endif
@yield('header-navbar')

<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-4">About <span class="text-primary">Student Portal</span></h1>
            <p class="lead text-muted mb-4">Empowering students through collaboration and shared knowledge. Our platform is built by students, for students.</p>
            <p class="mb-4">Student Portal is the biggest online learning platform dedicated to providing high-quality educational resources, expert guidance, and a vibrant community where learners can ask questions and share their expertise.</p>
            <div class="row g-4 mt-2">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3 fa-2x"></i>
                        <span class="fw-bold">Expert Answers</span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3 fa-2x"></i>
                        <span class="fw-bold">Study Groups</span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3 fa-2x"></i>
                        <span class="fw-bold">Free Resources</span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3 fa-2x"></i>
                        <span class="fw-bold">Community Support</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mt-5 mt-lg-0">
            <img src="https://img.freepik.com/free-vector/learning-concept-illustration_114360-6186.jpg" class="img-fluid rounded shadow-lg" alt="About Student Portal">
        </div>
    </div>

    <div class="row mt-5 pt-5 text-center">
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-light rounded-4 shadow-sm h-100">
                <i class="fas fa-bullseye text-primary fa-3x mb-3"></i>
                <h3 class="fw-bold">Our Mission</h3>
                <p class="text-muted">To bridge the gap between students and knowledge by providing a collaborative ecosystem for learning.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-light rounded-4 shadow-sm h-100">
                <i class="fas fa-eye text-primary fa-3x mb-3"></i>
                <h3 class="fw-bold">Our Vision</h3>
                <p class="text-muted">To become the go-to destination for every student seeking help, guidance, and academic growth.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-light rounded-4 shadow-sm h-100">
                <i class="fas fa-heart text-primary fa-3x mb-3"></i>
                <h3 class="fw-bold">Our Values</h3>
                <p class="text-muted">Integrity, collaboration, and a passion for excellence in education shape everything we do.</p>
            </div>
        </div>
    </div>
</div>

@include('footer')
