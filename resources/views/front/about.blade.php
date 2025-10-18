@extends('layouts.front')

@section('page_style')
@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'About Us',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'About Us']
]
])

@include('front_includes.scrolling_ticker')

<!-- About Us Section Start -->
<div class="why-choose-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <!-- Why Choose Image Box Start -->
                <div class="why-choose-image-box">
                    <!-- Why Choose Image Start -->
                    <div class="why-choose-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('front_assets/images/why-choose-image.jpg') }}" alt="" loading="lazy">
                        </figure>
                    </div>
                    <!-- Why Choose Image End -->
                </div>
                <!-- Why Choose Image Box End -->
            </div>
            <div class="col-lg-7">
                <!-- Why Choose Content Start -->
                <div class="why-choose-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">About us</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">ADVANCING YOUR BUSINESS WITH PROFESSIONAL SKILL AND TRUST</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We specialise in product development, registration, distribution, manufacturing, life-cycle management and import/export of pharmaceutical and medical devices. These speciality services are based on a foundation of innovation in technical management, procedures and practices, regulatory excellence and patient-first values.</p>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We also help our partner to maintain their GMP Compliance, product registration and regulatory compliance through our highly skilled quality and regulatory professionals.</p>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">With a focus on compliance, safety and global standards, our team of professionals work relentlessly to deliver reliable and affordable healthcare products. We aim to bridge the gap between simple to advanced medical technology and patient needs whether through life-saving medications or cutting-edge medical devices.</p>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">At UKI Pharma, we believe that healthcare professionals should be accessible, effective and continually evolving. That’s why our partnerships R&D efforts and manufacturing capabilities are driven by integrity transparency and excellence.</p>
                    </div>
                    <!-- Section Title End -->
                </div>
                <!-- Why Choose Content End -->
            </div>
        </div>
    </div>
</div>
<!-- About Us Section End -->

<!-- About Us Section Start -->
<div class="why-choose-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <!-- Why Choose Content Start -->
                <div class="why-choose-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our Mission</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Driving Better Health Through Purpose</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">To improve global health by delivering high-quality, affordable pharmaceutical products and reliable medical devices. We are committed to innovation, compliance, and integrity—ensuring every product we provide enhances patient care and supports the medical community worldwide.</p>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">To provide end to end services for our clients/partners to launch their product to the UK and EU market on time with full EU/UK GMP and GDP Compliance.</p>
                    </div>
                    <!-- Section Title End -->
                </div>
                <!-- Why Choose Content End -->
            </div>
            <div class="col-lg-5">
                <!-- Why Choose Image Box Start -->
                <div class="why-choose-image-box">
                    <!-- Why Choose Image Start -->
                    <div class="why-choose-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('front_assets/images/why-choose-image.jpg') }}" alt="" loading="lazy">
                        </figure>
                    </div>
                    <!-- Why Choose Image End -->
                </div>
                <!-- Why Choose Image Box End -->
            </div>
        </div>
    </div>
</div>
<!-- About Us Section End -->

<!-- Our Core Value Section Start -->
<div class="our-core-value">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <!-- Core Value Image Start -->
                <div class="core-value-image">
                    <div class="value-image-box-1">
                        <div class="value-img-1">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('front_assets/images/value-img-1.jpg') }}" alt="" loading="lazy">
                            </figure>
                        </div>
                    </div>
                    <div class="value-image-box-2">
                        <!-- About Experience Box Start -->
                        <div class="about-experience-box" style="background: #f5f5f5;">
                            <img src="{{ asset('front_assets/images/logo.png') }}" alt="" loading="lazy">
                        </div>
                        <!-- About Experience Box End -->

                        <div class="value-img-2">
                            <figure class="image-anime">
                                <img src="{{ asset('front_assets/images/value-img-2.jpg') }}" alt="" loading="lazy">
                            </figure>
                        </div>
                    </div>
                </div>
                <!-- Our Value Image End -->
            </div>

            <div class="col-lg-6">
                <!-- Core Value Content Start -->
                <div class="core-value-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our Vision</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Our Vision for a Healthier Tomorrow</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">To become a globally trusted healthcare partner, recognized for our excellence in pharmaceutical and medical device supply & distribution, quality services for GMP & GDP Compliance, Pharmacovigilance and Regulatory Affairs. We aim to lead with science, serve with compassion, and shape a healthier future through sustainable and accessible healthcare solutions.</p>
                    </div>
                    <!-- Section Title End -->
                </div>
                <!-- Core Value Content End -->
            </div>
        </div>
    </div>
</div>
<!-- Our Value Section End -->

@endsection

@section('page_script')

@endsection