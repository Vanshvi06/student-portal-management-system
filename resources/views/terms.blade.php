@include('header')
@if (session()->get('uname') !== null)
    @yield('header-main-logged')
@else
    @yield('header-main')
@endif
@yield('header-navbar')

<div class="container my-5">
    <div class="card border-0 shadow-sm p-5 rounded-4">
        <h1 class="fw-bold mb-4">Terms of Service</h1>
        <p class="text-muted mb-5">By using Student Portal, you agree to the following terms.</p>

        <section class="mb-5">
            <h3 class="fw-bold text-success mb-3">1. User Conduct</h3>
            <p>Users must be respectful to others. Hate speech, harassment, or sharing of copyrighted material you do not own is strictly prohibited. We are a community of learners, and helpfulness is our core value.</p>
        </section>

        <section class="mb-5">
            <h3 class="fw-bold text-success mb-3">2. Account Responsibility</h3>
            <p>You are responsible for maintaining the confidentiality of your account credentials. You are also responsible for all activities that occur under your account.</p>
        </section>

        <section class="mb-5">
            <h3 class="fw-bold text-success mb-3">3. Content Ownership</h3>
            <p>By posting content on Student Portal, you grant us a non-exclusive license to use, store, and display that content as part of the platform's services.</p>
        </section>

        <section class="mb-5">
            <h3 class="fw-bold text-success mb-3">4. Termination</h3>
            <p>We reserve the right to suspend or terminate accounts that violate our terms or engage in behavior harmful to the community.</p>
        </section>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-5 py-2 fw-bold">I Agree & Return Home</a>
        </div>
    </div>
</div>

@include('footer')
