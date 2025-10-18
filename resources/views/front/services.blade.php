@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Our services',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Our services']
]
])

@include('front_includes.scrolling_ticker')

<!-- Page Services Section Start -->
<div class="page-services">
    <div class="container">
        <!-- Section Title Start -->
        <div class="section-title">
            <h2 class="text-anime-style-3" data-cursor="-opaque" style="text-align: center;">Our Services</h2>
        </div>
        <!-- Section Title End -->
        <div class="row service-list">
            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item active wow fadeInUp">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service5.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/gmp-gdp-compliance-remediation')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/gmp-gdp-compliance-remediation')}}">GMP, GDP and GPvP – Compliance & Remediation</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item active wow fadeInUp">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service4.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/mia')}}"><img src="{{ asset('front_assets/{{ asset('front_assets/images/arrow-white.svg') }}') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/mia')}}">MIA</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item active wow fadeInUp">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service7.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/wda-gdp')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/wda-gdp')}}">WDA/GDP</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service2.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/regulatory')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/regulatory')}}">Regulatory</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service3.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/pharmacovigilance')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/pharmacovigilance')}}">Pharmacovigilance</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service1.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/licencing')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/licencing')}}">Licensing</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service-1.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/product-development-co-development')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/product-development-co-development')}}">Product Development / Co-Development</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service-2.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/qualified-person')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/qualified-person')}}">Qualified Person (QP)</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/gallery-5.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/rp-rpi')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/rp-rpi')}}">RP & RPi</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service6.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/gmp-gdp-iso-auditing')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/gmp-gdp-iso-auditing')}}">GMP. GDP and ISO 13485 auditing</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service8.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/confident-compliance')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/confident-compliance')}}">Confident Compliance</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service9.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/confident-compliance')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/skilled-in-specialities')}}">Skilled In Specialities</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>

            <div class="col-lg-4 col-md-6">
                <!-- Service Item Start -->
                <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Service Image Start -->
                    <div class="service-image">
                        <img src="{{ asset('front_assets/images/service10.jpg') }}" alt="" loading="lazy">
                    </div>
                    <!-- Service Image End -->

                    <!-- Service Body Start -->
                    <div class="service-body">
                        <!-- Service Body Header Start -->
                        <div class="service-body-header">
                            <!-- Service Readmore Button Start -->
                            <div class="service-readmore-btn">
                                <a href="{{URL::to('/confident-compliance')}}"><img src="{{ asset('front_assets/images/arrow-white.svg') }}" alt="" loading="lazy"></a>
                            </div>
                            <!-- Service Readmore Button End -->
                        </div>
                        <!-- Service Body Header End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{URL::to('/tangible-business-efficiencies')}}">Tangible Business Efficiencies</a></h3>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Body End -->
                </div>
                <!-- Service Item End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Services Section End -->

@endsection

@section('page_script')

@endsection