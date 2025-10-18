@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Responsible Person (RP) and RPi (Responsible Person for Import)',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Services', 'url' => route('site.services')],
['label' => 'Responsible Person (RP) and RPi (Responsible Person for Import)']
]
])

@include('front_includes.scrolling_ticker')

<!-- Page Service Single Start -->
<div class="page-service-single">
    <div class="container">
        <div class="row">
            @include('front_includes.core_services_sidebar')

            <div class="col-lg-8">
                <!-- Service Single Content Start -->
                <div class="service-single-content">
                    <!-- Page Single image Start -->
                    @include('front_includes.single_img', ['img' => 'front_assets/images/service8.jpg'])
                    <!-- Page Single image End -->

                    <!-- Service Entry Start -->
                    <div class="service-entry">
                        <h2 class="text-anime-style-3">Responsible Person (RP) and RPi (Responsible Person for Import)</h2>

                        <div class="service-result-box">
                            <ul class="wow fadeInUp" data-wow-delay="0.2s">
                                <li>GDP Audit</li>
                                <li>Expert RP Services for warehouse, distribution and supply chain management.</li>
                                <li>Contract Recall and Mock Recall Services.</li>
                                <li>GDP Training</li>
                                <li>Self-Inspection</li>
                                <li>RPi Batch Release for EU QP Certified Products.</li>
                            </ul>
                        </div>
                    </div>
                    <!-- Service Entry End -->
                </div>
                <!-- Service Single Content End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Service Single End -->

@endsection

@section('page_script')

@endsection