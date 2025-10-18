@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'WDA/GDP',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Services', 'url' => route('site.services')],
['label' => 'WDA/GDP']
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
                        <h2 class="text-anime-style-3">WDA/GDP</h2>

                        <div class="service-result-box">
                            <ul class="wow fadeInUp" data-wow-delay="0.2s">
                                <li>Importation of product from the listed countries.</li>
                                <li>Export of UK QP Certified Pharmaceutical Products.</li>
                                <li>Management of the supply chain for the EU QP Certified Products which require RPi release in the UK before placing to the market.</li>
                                <li>Bonafide check for the wholesale and retail pharmaceutical customers.</li>
                                <li>Sales and Distribution.</li>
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