@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Qualified Person (QP)',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Services', 'url' => route('site.services')],
['label' => 'Qualified Person (QP)']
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
                        <h2 class="text-anime-style-3">Qualified Person (QP)</h2>

                        <div class="service-result-box">
                            <ul class="wow fadeInUp" data-wow-delay="0.2s">
                                <li>UK Batch Release</li>
                                <li>New Product Due Diligence</li>
                                <li>EU/UK GMP Audit</li>
                                <li>QP Declaration</li>
                                <li>Expert GMP Compliance Assessment</li>
                                <li>GMP Training</li>
                                <li>Self-Inspection</li>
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