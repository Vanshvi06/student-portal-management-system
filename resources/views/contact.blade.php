@include('header')
@if (session()->get('uname') !== null)
    @yield('header-main-logged')
@else
    @yield('header-main')
@endif
@yield('header-navbar')

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Get In <span class="text-primary">Touch</span></h1>
        <p class="lead text-muted">Have a question or need assistance? Our team is here to help you.</p>
    </div>

    <div class="row g-5">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-primary text-white">
                <h3 class="fw-bold mb-4">Contact Information</h3>
                <p class="mb-5 opacity-90">Fill out the form and our team will get back to you within 24 hours.</p>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Phone Number</h6>
                        <small class="opacity-90">+880 1234 567 890</small>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Email Address</h6>
                        <small class="opacity-90">support@studentportal.com</small>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-5">
                    <div class="bg-white text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Our Location</h6>
                        <small class="opacity-90">Dhaka, Bangladesh</small>
                    </div>
                </div>

                <div class="mt-auto">
                    <h6>Follow Us</h6>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="text-white fs-4"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-4"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white fs-4"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-4"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 p-4">
                @if (session('msg'))
                    <div class="alert alert-success mb-4 shadow-sm border-0">
                        <i class="fas fa-check-circle me-2"></i> {{ session('msg') }}
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Your Name</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-3 px-4 rounded-3" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control bg-light border-0 py-3 px-4 rounded-3" placeholder="john@example.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Subject</label>
                            <input type="text" name="subject" class="form-control bg-light border-0 py-3 px-4 rounded-3" placeholder="How can we help?" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Message</label>
                            <textarea name="message" rows="5" class="form-control bg-light border-0 py-3 px-4 rounded-3" placeholder="Write your message here..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow-sm w-100 mt-2">
                                Send Message <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@include('footer')
