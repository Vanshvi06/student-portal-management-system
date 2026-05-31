@include('header')
@if (session()->get('uname') !== null)
    @yield('header-main-logged')
@else
    @yield('header-main')
@endif
@yield('header-navbar')

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Frequently Asked <span class="text-primary">Questions</span></h1>
        <p class="lead text-muted">Everything you need to know about the Student Portal.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                            How do I ask a question?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            To ask a question, you first need to be logged in. Once logged in, you'll see a "What is your question?" box on the home page or you can click "Write/Post" in the sidebar.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 border-top">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                            Who can answer questions?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Anyone in the community can contribute! However, verified Instructors and Moderators provide expert guidance and ensure the quality of information.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 border-top">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                            Is there a mobile app?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Our platform is fully responsive and works perfectly on mobile browsers. We are currently working on a dedicated Android and iOS application.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 border-top">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                            How do I reset my password?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Go to the Login page and click "Forgot Password?". Enter your email, and you'll be able to set a new password securely.
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <p>Couldn't find what you were looking for?</p>
                <a href="{{ route('contact') }}" class="btn btn-primary rounded-pill px-4">Contact Support</a>
            </div>
        </div>
    </div>
</div>

@include('footer')
