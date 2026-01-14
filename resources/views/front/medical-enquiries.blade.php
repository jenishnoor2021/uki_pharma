@extends('layouts.front')

@section('page_style')

@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Medical Enquiries',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Medical Enquiries']
]
])

@include('front_includes.scrolling_ticker')

<!-- Contact Form Map Section Start -->
<div class="contact-form-map">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Contact Form Box start -->
                <div class="contact-form-box">
                    <!-- Contact Us Content Start -->
                    <div class="contact-us-content contact-form-box">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Medical Enquiries</h3>
                            <p class="wow fadeInUp" data-wow-delay="0.2s" style="font-weight: 600;">Dear Customer/Patient,</p>
                            <p class="wow fadeInUp" data-wow-delay="0.2s" style="font-weight: 600;">
                                If you are taking or using a product that is supplied by UKI Pharma & Medical Devices Limited and either:<br>
                            <ul>
                                <li style="margin: 10px 0;font-weight: 600;">Have a concern about the product, or</li>
                                <li style="font-weight: 600;">Experience a side-effect that is not already stated with your product information</li>
                            </ul>
                            </p>
                            <p class="wow fadeInUp" data-wow-delay="0.2s" style="font-weight: 600;">Please report this to us immediately.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Info List Start -->
                        <div class="contact-info-list">
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="icon-box">
                                    <img src="{{ asset('front_assets/images/icon-phone.svg') }}" alt="" loading="lazy">
                                </div>
                                <div class="contact-item-content">
                                    <p>For urgent reporting please call:</p>
                                    <h3><a href="tel:+442087325454">+44 20 8732 5454</a></h3>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                                <div class="icon-box">
                                    <img src="{{ asset('front_assets/images/icon-mail.svg') }}" alt="" loading="lazy">
                                </div>
                                <div class="contact-item-content">
                                    <p>For non-urgent reporting email:</p>
                                    <h3><a href="mailto:admin@ukipmd.co.uk">admin@ukipmd.co.uk</a></h3>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->
                        </div>
                        <!-- Contact Info List End -->
                    </div>
                    <!-- Contact Us Content End -->

                    <!-- Contact Form Box End -->
                    <div class="contact-us-form">
                        <!-- Section Title Start -->
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Medical Enquiries</h2>
                            <p>Please provide us with the following information:</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Form Start -->
                        <div class="contact-form wow fadeInUp" data-wow-delay="0.4s">
                            @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="mdi mdi-check-all me-2"></i>
                                {{ session()->get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            <form action="{{ route('storeEnquiries') }}" method="POST" name="enquiresForm" id="enquiresForm">
                                @csrf
                                <input type="text" name="website" style="display:none">
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="fname" class="form-control" id="fname" placeholder="First Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="lname" class="form-control" id="lname" placeholder="Last Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="number" name="contact" class="form-control" id="contact" placeholder="Phone" oninput="this.value = this.value.slice(0, 10);" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-12 mb-4">
                                        <input type="text" name="consumer" class="form-control" id="consumer" placeholder="Consumer/User or Reporting on behalf of someone" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="product" class="form-control" id="product" placeholder="Name Of The Product" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="batch" class="form-control" id="batch" placeholder="Batch Number / Expire Date" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <textarea name="message" class="form-control" id="message" rows="4" placeholder="Details of your specific concern..."></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div id="form-spinner" style="display: none;" class="text-center mt-3 mb-5">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn-default btn-border" id="submitBtn"><span>Submit Message</span></button>
                                        <!-- <div id="msgSubmit" class="h3 hidden"></div> -->
                                    </div>
                                </div>
                            </form>
                            <p class="form_not" style="color:#FFF;margin:0;margin-top:10px;">NOTE: If you require any medical advice, please contact your GP or healthcare professional. UKI does not provide any medical advice.</p>
                        </div>
                        <!-- Contact Form End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact Form Map Section End -->

@endsection

@section('page_script')
<script>
    document.getElementById('enquiresForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const spinner = document.getElementById('form-spinner');

        // Disable button & show spinner
        submitBtn.disabled = true;
        spinner.style.display = 'block';
    });
</script>
@endsection