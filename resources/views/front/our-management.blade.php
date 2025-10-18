@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Our Management',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Our Management']
]
])

@include('front_includes.scrolling_ticker')

<!-- About Us Section Start -->
<div class="why-choose-us" style="background: #F5F5F5;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <!-- Why Choose Content Start -->
                <div class="why-choose-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Managing Director</h3>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Dr. Ahilan has 35 years of experience in pharma industry. Directorships in Pharmaceutical Sciences, Regulatory and Medical Affairs and Global Operations for listed MNCs, Designated “Responsible Person” for Warehousing & Distribution by MHRA as well as a recognised Expert Report writer (ChemPharm) for licensing and variation submissions. Also, a UK BSi Qualified Lead Auditor.</p>
                        <h4 style="margin-top: 30px;"><strong>Managing Director</strong></h4>
                        <h6 style="margin-top: 5px;">Dr Ahilan Nithiananthan</h6>
                    </div>
                    <!-- Section Title End -->
                </div>
                <!-- Why Choose Content End -->
            </div>
            <div class="col-lg-4">
                <div class="why-choose-image-box">
                    <div class="why-choose-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('front_assets/images/Ahilan.jpg') }}" alt="" loading="lazy">
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About Us Section End -->

<!-- About Us Section Start -->
<div class="why-choose-us" style="background: #02497f1c;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4">
                <div class="why-choose-image-box">
                    <div class="why-choose-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('front_assets/images/Cinmoy_Photo.jpg') }}" alt="" loading="lazy">
                        </figure>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <!-- Why Choose Content Start -->
                <div class="why-choose-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Managing Director</h3>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Cinmoy Dey has more than 20 Years of experience in Pharmaceutical Industry in the UK & Ireland, which includes senior position, such as Director of Quality, Head of EU QP/RP Team, UK Technical Director for Quality, Regulatory Affair & PV. Lead Auditor in several multinational companies. Cinmoy Dey is also a UK MHRA registered Qualified Person (QP), Responsible Person for Import (RPi) and experienced pharmaceutical consultant.</p>
                        <h4 style="margin-top: 30px;"><strong>Managing Director</strong></h4>
                        <h6 style="margin-top: 5px;">Cinmoy Dey</h6>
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
<div class="why-choose-us" style="background: #F5F5F5;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <!-- Why Choose Content Start -->
                <div class="why-choose-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Head of Regulatory Affairs and PV</h3>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Paresh has a pharmacy background and a stellar track record, spanning over 15 years in regulatory affairs and quality expertise. He is a highly experienced RA professional and worked predominantly CMC focused roles and has worked for several different company’s pharmaceuticals and medical devices across UK, Europe, the Middle East, Asia Pacific and USA markets.</p>
                        <h4 style="margin-top: 30px;"><strong>Head of Regulatory Affairs and PV</strong></h4>
                        <h6 style="margin-top: 5px;">Paresh Baldaniya</h6>
                    </div>
                    <!-- Section Title End -->
                </div>
                <!-- Why Choose Content End -->
            </div>
            <div class="col-lg-4">
                <div class="why-choose-image-box">
                    <div class="why-choose-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('front_assets/images/paresh.jpg') }}" alt="" loading="lazy">
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About Us Section End -->

@endsection

@section('page_script')

@endsection