@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'GMP, GDP, Compliance and Remediation',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Services', 'url' => route('site.services')],
['label' => 'GMP, GDP, Compliance and Remediation']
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
                        <h2 class="text-anime-style-3">GMP, GDP, Compliance and Remediation</h2>

                        <div class="service-result-box">
                            <ul class="wow fadeInUp" data-wow-delay="0.2s">
                                <li>QMS Services</li>
                                <li>EUGMP Audit for Finished Product (FP) Manufacturing Site, Active Pharmaceutical Ingredient (API) Manufacturing Site and UK/EU QC Testing Laboratory.</li>
                                <li>Preparation of Product Quality Review (PQR).</li>
                                <li>Expert Support for Process Validation and Batch Size Scale UP.</li>
                                <li>New Product Introduction.</li>
                                <li>Expert Support for FP Analytical Method Transfer.</li>
                                <li>Handling of Market Complaint.</li>
                                <li>Handling of Deviation, OOS or any GMP Non-Compliance etc.</li>
                                <li>Writing of SOPs for GMP and GDP Operations.</li>
                                <li>Product Life Cycle Management.</li>
                                <li>Management and Handling of MHRA and EU GMP Audit.</li>
                                <li>Provide full remediation services through our highly skilled technical team for the client under the UK and EU National Regulatory Authority enforcement action.</li>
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