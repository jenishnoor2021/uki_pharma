@extends('layouts.front')

@section('page_style')
@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Career',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Career']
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

                    <!-- Contact Form Box End -->
                    <div class="contact-us-form" style="width: 100%;">
                        <!-- Section Title Start -->
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Career</h2>
                            <p>Build Your Career with Us</p>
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
                            <form action="{{ route('storeCareer') }}" method="POST" name="careerForm" id="careerForm" enctype="multipart/form-data">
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

                                    <!-- <div class="form-group col-12 mb-4">
                                        <input type="text" name="qualification" class="form-control" id="qualification" placeholder="Qualification" required>
                                        <div class="help-block with-errors"></div>
                                    </div> -->

                                    <div class="form-group col-12 mb-4">
                                        <label for="file" class="form-label" style="color: #fff;">Upload Your Resume</label>
                                        <input type="file" name="file" class="form-control" id="file" accept=".pdf,.doc,.docx" placeholder="Upload Your Resume" required>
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
                                        <button type="submit" class="btn-default btn-border" id="submitBtn"><span>Submit</span></button>
                                        <!-- <div id="msgSubmit" class="h3 hidden"></div> -->
                                    </div>
                                </div>
                            </form>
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
    document.getElementById('careerForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const spinner = document.getElementById('form-spinner');

        // Disable button & show spinner
        submitBtn.disabled = true;
        spinner.style.display = 'block';
    });
</script>
@endsection