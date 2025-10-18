@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Our People',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Our People']
]
])

@include('front_includes.scrolling_ticker')

<!-- Our Team Section Start -->
<div class="our-team">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <!-- Section Title Start -->
                <div class="section-title section-title-center">
                    <h3 class="wow fadeInUp">Our team</h3>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Collaboration at the core of innovation</h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6">
                <!-- Team Member Item Start -->
                <div class="team-item wow fadeInUp">
                    <!-- Team Image Start -->
                    <div class="team-image">
                        <a href="#" data-cursor-text="View">
                            <figure>
                                <img src="{{ asset('front_assets/images/team-1.jpg') }}" alt="" loading="lazy">
                            </figure>
                        </a>

                        <!-- Team Social Icon Start -->
                        <div class="team-social-icon">
                            <ul>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <!-- Team Social Icon End -->
                    </div>
                    <!-- Team Image End -->

                    <!-- Team Content Start -->
                    <div class="team-content">
                        <h3><a href="#">Dr. James Carter</a></h3>
                        <p>Molecular Biologist</p>
                    </div>
                    <!-- Team Content End -->
                </div>
                <!-- Team Member Item End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Team Member Item Start -->
                <div class="team-item wow fadeInUp" data-wow-delay="0.2s">
                    <!-- Team Image Start -->
                    <div class="team-image">
                        <a href="#" data-cursor-text="View">
                            <figure>
                                <img src="{{ asset('front_assets/images/team-2.jpg') }}" alt="" loading="lazy">
                            </figure>
                        </a>

                        <!-- Team Social Icon Start -->
                        <div class="team-social-icon">
                            <ul>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <!-- Team Social Icon End -->
                    </div>
                    <!-- Team Image End -->

                    <!-- Team Content Start -->
                    <div class="team-content">
                        <h3><a href="#">Dr. Olivia Hughes</a></h3>
                        <p>Research Chemist</p>
                    </div>
                    <!-- Team Content End -->
                </div>
                <!-- Team Member Item End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Team Member Item Start -->
                <div class="team-item wow fadeInUp" data-wow-delay="0.4s">
                    <!-- Team Image Start -->
                    <div class="team-image">
                        <a href="#" data-cursor-text="View">
                            <figure>
                                <img src="{{ asset('front_assets/images/team-3.jpg') }}" alt="" loading="lazy">
                            </figure>
                        </a>

                        <!-- Team Social Icon Start -->
                        <div class="team-social-icon">
                            <ul>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <!-- Team Social Icon End -->
                    </div>
                    <!-- Team Image End -->

                    <!-- Team Content Start -->
                    <div class="team-content">
                        <h3><a href="#">Dr. Ethan Roberts</a></h3>
                        <p>Project Lead</p>
                    </div>
                    <!-- Team Content End -->
                </div>
                <!-- Team Member Item End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Team Member Item Start -->
                <div class="team-item wow fadeInUp" data-wow-delay="0.6s">
                    <!-- Team Image Start -->
                    <div class="team-image">
                        <a href="#" data-cursor-text="View">
                            <figure>
                                <img src="{{ asset('front_assets/images/team-4.jpg') }}" alt="" loading="lazy">
                            </figure>
                        </a>

                        <!-- Team Social Icon Start -->
                        <div class="team-social-icon">
                            <ul>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <!-- Team Social Icon End -->
                    </div>
                    <!-- Team Image End -->

                    <!-- Team Content Start -->
                    <div class="team-content">
                        <h3><a href="#">Dr. Noah Clark</a></h3>
                        <p>Lab Manager</p>
                    </div>
                    <!-- Team Content End -->
                </div>
                <!-- Team Member Item End -->
            </div>
        </div>
    </div>
</div>
<!-- Our Team Section End -->

@endsection

@section('page_script')

@endsection