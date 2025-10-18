@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Pharmacovigilance',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Services', 'url' => route('site.services')],
['label' => 'Pharmacovigilance']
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
                        <h2 class="text-anime-style-3">Pharmacovigilance</h2>

                        <div class="service-result-box">
                            <ul class="wow fadeInUp" data-wow-delay="0.2s">
                                <li>QPPV Services</li>
                                <li>Medical Information Case Processing</li>
                                <li>Drug Safety Reporting</li>
                                <li>Risk Management Plans</li>
                                <li>PSURs</li>
                                <li>xEVMPD Compliance</li>
                                <li>Eudra Vigilance Services</li>
                                <li>PV Training</li>
                                <li>Regulatory Intelligence - Post Marketing</li>
                                <li>Signal Detection, Evaluation & Management</li>
                                <li>Literature Services</li>
                                <li>Global PV Compliance</li>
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