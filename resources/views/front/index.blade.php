@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

<!-- Hero Section Start -->
<div class="hero hero-slider-layout dark-section">
    <div class="swiper">
        <div class="swiper-wrapper">
            <!-- Hero Slide Start -->
            <div class="swiper-slide">
                <div class="hero-slide">
                    <!-- Slider Image Start -->
                    <div class="hero-slider-image">
                        <img src="{{ asset('front_assets/images/hero-bg.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Slider Image End -->

                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <!-- Hero Content Start -->
                                <div class="hero-content">
                                    <!-- Section Title Start -->
                                    <div class="section-title">
                                        <h3 class="wow fadeInUp">The Science Behind Smarter Solutions</h3>
                                        <h1 class="text-anime-style-3" data-cursor="-opaque">YOUR TRUSTED PARTNER FOR RELIABLE, SAFE AND AFFORDABLE PHARMACEUTICALS & MEDICAL DEVICES</h1>
                                        <p class="wow fadeInUp" data-wow-delay="0.2s">With decades of experience and a future-focused mindset, we support clients with the right technical support they need to succeed in supplying safe and affordable medicines for the healthcare industry and health service providers.</p>
                                    </div>
                                    <!-- Section Title End -->

                                    <!-- Hero Button Start -->
                                    <div class="hero-btn wow fadeInUp" data-wow-delay="0.4s">
                                        <a href="{{URL::to('/contact')}}" class="btn-default btn-highlighted">Contact Us</a>
                                        <a href="{{URL::to('/services')}}" class="btn-default btn-border">Explore Our Service</a>
                                    </div>
                                    <!-- Hero Button End -->

                                    <!-- Hero Body Start -->
                                    <div class="hero-body wow fadeInUp" data-wow-delay="0.6s">
                                        <!-- Hero Experience Box Start -->
                                        <div class="hero-experience-box">
                                            <h2><span class="counter">30</span>+</h2>
                                            <p>Years Of Experience</p>
                                        </div>
                                        <!-- Hero Experience Box End -->
                                    </div>
                                    <!-- Hero Body End -->
                                </div>
                                <!-- Hero Content End -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Hero Slide End -->
        </div>
    </div>
</div>
<!-- Hero Section End -->

@include('front_includes.scrolling_ticker')

<!-- About Us Section Start -->
<div class="why-choose-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="why-choose-content">
                    <div class="section-title">
                        <h3 class="wow fadeInUp">About us</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">ADVANCING YOUR BUSINESS WITH PROFESSIONAL SKILL AND TRUST</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We specialise in product development, registration, distribution, manufacturing, life-cycle management and import/export of pharmaceutical and medical devices. These speciality services are based on a foundation of innovation in technical management, procedures and practices, regulatory excellence and patient-first values.</p>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We also help our partner to maintain their GMP Compliance, product registration and regulatory compliance through our highly skilled quality and regulatory professionals.</p>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">With a focus on compliance, safety and global standards, our team of professionals work relentlessly to deliver reliable and affordable healthcare products. We aim to bridge the gap between simple to advanced medical technology and patient needs whether through life-saving medications or cutting-edge medical devices.</p>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">At UKI Pharma, we believe that healthcare professionals should be accessible, effective and continually evolving. That’s why our partnerships R&D efforts and manufacturing capabilities are driven by integrity transparency and excellence.</p>
                    </div>
                    <div class="why-choose-body">
                        <div class="why-choose-item-box">
                            <div class="why-choose-btn wow fadeInUp" data-wow-delay="0.8s" style="margin-top:0;">
                                <a href="{{URL::to('/about')}}" class="btn-default">about us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="why-choose-image-box">
                    <div class="why-choose-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('front_assets/images/why-choose-image.jpg') }}" alt="" loading="lazy">
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About Us Section End -->

<!-- Our Services Section Start -->
<div id="services-content">
</div>
<!-- Our Services Section End -->

@endsection

@section('page_script')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#travel_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "F j, Y",
        minDate: "today"
    });

    window.addEventListener('load', function() {
        fetch('/load-services')
            .then(response => response.text())
            .then(html => {
                document.getElementById('services-content').innerHTML = html;

                if ($('.service-slider').length) {
                    const testimonial_slider = new Swiper('.service-slider', {
                        slidesPerView: 1,
                        speed: 1000,
                        spaceBetween: 30,
                        loop: true,
                        autoplay: {
                            delay: 5000,
                        },
                        pagination: {
                            el: '.service-pagination',
                            clickable: true,
                        },
                        breakpoints: {
                            0: {
                                slidesPerView: 2, // Mobile up to 575px
                            },
                            576: {
                                slidesPerView: 3, // Tablet up to 991px
                            },
                            992: {
                                slidesPerView: 4, // Desktop 992px and above
                            },
                        }
                    });
                }

            });
    });
</script>
@endsection