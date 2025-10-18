@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Regulatory',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Services', 'url' => route('site.services')],
['label' => 'Regulatory']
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
                        <h2 class="text-anime-style-3">Regulatory</h2>
                        <h4 class="wow fadeInUp">Regulatory Services – From Strategy to Successful Launch</h4>
                        <p class="wow fadeInUp">We offer comprehensive regulatory support tailored to guide your product from early strategic planning through to launch and beyond. Our team brings deep expertise in UK, EU, and global regulatory pathways, ensuring your development program is both efficient and compliant.</p>

                        <div class="service-result-box">
                            <h4 class="wow fadeInUp" id="end-to-end-regulatory">End-to-End Regulatory Strategy to Product Launch:</h4>
                            <ul class="wow fadeInUp" data-wow-delay="0.2s">
                                <li>Strategic regulatory planning aligned with your commercial objectives</li>
                                <li>Expert guidance for Scientific Advice Meetings (SAMs) with MHRA and European regulatory bodies</li>
                                <li>Communication and liaison with health authorities</li>
                                <li>Recommendations on optimal submission routes across the UK and EU</li>
                                <li>Support with UK-specific routes including ILAP (Innovative Licensing and Access Pathway) and Unfettered Access Procedure (UAP)</li>
                                <li>Navigation of collaborative review initiatives such as Project Orbis and the Access Consortium</li>
                                <li>Full preparation and submission of Marketing Authorisation Applications (MAAs)</li>
                                <li>Direct interaction with regulatory agencies throughout assessment</li>
                                <li>Management of agency questions and negotiations during review</li>
                                <li>Pre-approval review of promotional and launch materials</li>
                                <li>Product launch coordination across regulatory, marketing, and distribution functions</li>
                                <li>Regulatory support for unlicensed medicines ("specials")</li>
                                <li>MHRA submissions made on your behalf via direct portal access</li>
                            </ul>
                        </div>

                        <div class="service-result-box">
                            <h4 class="wow fadeInUp" id="post-marketing-regulatory">Post-Marketing Support & Lifecycle Management:</h4>
                            <p class="wow fadeInUp">Our post-approval services ensure ongoing compliance and successful lifecycle management for your products.</p>
                            <ul class="wow fadeInUp" data-wow-delay="0.2s">
                                <li>Regulatory gap assessments to identify and resolve compliance issues</li>
                                <li>Artwork and packaging mock-up development and review</li>
                                <li>Variation applications: strategy, authoring, and submission</li>
                                <li>Article 61(3) notifications and updates</li>
                                <li>CMC, clinical, and safety-related variations</li>
                                <li>Resolution of regulatory deficiencies and Requests for Information (RFIs)</li>
                                <li>Line extensions and formulation changes</li>
                                <li>Authoring and updates of Quality Overall Summaries (QOS)</li>
                                <li>Periodic Safety Update Reports (PSURs) and post-approval commitments</li>
                                <li>eCTD publishing, baseline creation, and NTA-to-eCTD conversions</li>
                                <li>Generic product applications</li>
                                <li>Updating SmPCs, PILs, labelling, and packaging artwork</li>
                                <li>Patient Information Leaflet user testing coordination</li>
                                <li>Company Core Data Sheet (CCDS) alignment and harmonization</li>
                                <li>Translation and linguistic validation of regulatory documents</li>
                                <li>Proofreading and quality control of all submissions</li>
                                <li>NIMAR (Notification of Intention to Market a Medicine) support</li>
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