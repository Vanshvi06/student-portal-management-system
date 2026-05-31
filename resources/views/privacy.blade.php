@include('header')
@if (session()->get('uname') !== null)
    @yield('header-main-logged')
@else
    @yield('header-main')
@endif
@yield('header-navbar')

<div class="container my-5">
    <div class="card border-0 shadow-sm p-5 rounded-4">
        <h1 class="fw-bold mb-4">Privacy Policy</h1>
        <p class="text-muted mb-5">Last Updated: April 16, 2026</p>

        <section class="mb-5">
            <h3 class="fw-bold text-primary mb-3">1. Information We Collect</h3>
            <p>At Student Portal, we collect basic information during registration, such as your name, username, and email address. We also collect usage data to improve your experience on our platform.</p>
        </section>

        <section class="mb-5">
            <h3 class="fw-bold text-primary mb-3">2. How We Use Your Information</h3>
            <p>Your information is used to personalize your experience, allow you to participate in community discussions, and notify you of updates or responses to your questions.</p>
        </section>

        <section class="mb-5">
            <h3 class="fw-bold text-primary mb-3">3. Data Protection</h3>
            <p>We implement a variety of security measures to maintain the safety of your personal information. Your passwords are encrypted, and we do not sell your data to third parties.</p>
        </section>

        <section class="mb-5">
            <h3 class="fw-bold text-primary mb-3">4. Cookies</h3>
            <p>We use cookies to understand and save your preferences for future visits and compile aggregate data about site traffic and site interaction so that we can offer better site experiences.</p>
        </section>

        <div class="alert alert-light border shadow-sm">
            If you have any questions regarding this privacy policy, you may contact us using the information on our <a href="{{ route('contact') }}">Contact Us</a> page.
        </div>
    </div>
</div>

@include('footer')
