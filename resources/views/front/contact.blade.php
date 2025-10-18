@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Contact us',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Contact us']
]
])

@include('front_includes.scrolling_ticker')

<!-- Page Contact Us Start -->
<div class="page-contact-us">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Contact Us Box Start -->
                <div class="contact-us-box">
                    <!-- Contact Us Content Start -->
                    <div class="contact-us-content contact-form-box">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Contact us</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Have Questions? We're Ready to Help</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Whether you're looking to collaborate, inquire about our research, or simply have a question — we're just a message away. Reach out to our team and we'll get back you with the information you need.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Info List Start -->
                        <div class="contact-info-list">
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="icon-box">
                                    <img src="{{ asset('front_assets/images/icon-phone.svg') }}" alt="" loading="lazy">
                                </div>
                                <div class="contact-item-content">
                                    <p>Contact</p>
                                    <h3><a href="tel:00442087325454">00442087325454</a><br><a href="tel:00447440028239">00447440028239</a></h3>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                                <div class="icon-box">
                                    <img src="{{ asset('front_assets/images/icon-mail.svg') }}" alt="" loading="lazy">
                                </div>
                                <div class="contact-item-content">
                                    <p>Email</p>
                                    <h3><a href="mailto:admin@ukipmd.co.uk">admin@ukipmd.co.uk</a></h3>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.8s">
                                <div class="icon-box">
                                    <img src="{{ asset('front_assets/images/icon-location.svg') }}" alt="" loading="lazy">
                                </div>
                                <div class="contact-item-content">
                                    <p>Address</p>
                                    <h3>UKI Pharma and Medical Devices Limited. Devonshire House, 582 Honeypot Lane, Stanmore, London, HA7 1JS, United Kingdom.</h3>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->
                        </div>
                        <!-- Contact Info List End -->
                    </div>
                    <!-- Contact Us Content End -->

                    <!-- Contact Us Image Start -->
                    <div class="contact-us-image">
                        <!-- Contact Form Box End -->
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque" style="color: #FFF;">Get in touch with us</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s" style="color: #FFF;">We're here to answer your questions & explore new possibilities together.</p>
                        </div>

                        <!-- Contact Form Start -->
                        <div class="contact-form wow fadeInUp" data-wow-delay="0.4s">
                            @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="mdi mdi-check-all me-2"></i>
                                {{ session()->get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <form action="{{ route('storeContact') }}" method="POST" name="contactForm1" id="contactForm1">
                                @csrf
                                <input type="text" name="website" style="display:none">
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="first_name" class="form-control" id="first_name" placeholder="First Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="last_name" class="form-control" id="last_name" placeholder="Last Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="number" name="contact" class="form-control" id="contact" placeholder="Phone" oninput="this.value = this.value.slice(0, 10);" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <textarea name="message" class="form-control" id="message" rows="4" placeholder="Message..."></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div id="form-spinner" style="display: none;" class="text-center mt-3 mb-5">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn-default btn-border" id="submitBtn"><span>Submit Message</span></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Contact Form End -->
                    </div>
                    <!-- Contact Us Image End -->
                </div>
                <!-- Contact Us Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Contact Us End -->

<!-- Contact Form Map Section Start -->
<div class="contact-form-map">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Contact Form Box start -->
                <div class="contact-form-box">
                    <!-- Google Map Start -->
                    <div class="google-map" style="width: 100%;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2478.086967805063!2d-0.29958522352395767!3d51.60329507183522!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48761408cfa72a5b%3A0xa1db72441f1b16b6!2sDevonshire%20House!5e0!3m2!1sen!2sin!4v1760595872379!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Google Map End -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact Form Map Section End -->

@endsection

@section('page_script')
<script>
    document.getElementById('contactForm1').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const spinner = document.getElementById('form-spinner');

        // Disable button & show spinner
        submitBtn.disabled = true;
        spinner.style.display = 'block';
    });
</script>
@endsection