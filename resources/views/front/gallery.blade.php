@extends('layouts.front')

@section('content')

@include('front_includes.page_header', [
'title' => 'Our gallery',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Our gallery']
]
])

@include('front_includes.scrolling_ticker')

<!-- Photo Gallery Section Start -->
<div class="page-gallery">
    <div class="container">
        <!-- gallery section start -->
        <div class="row gallery-items page-gallery-box">
            @foreach($galleries as $gallery)
            <div class="col-lg-4 col-6">
                <!-- Image Gallery start -->
                <div class="photo-gallery wow fadeInUp">
                    <a href="{{ asset($gallery->file) }}" data-cursor-text="View">
                        <figure class="image-anime">
                            <img src="{{ asset($gallery->file) }}" alt="" loading="lazy">
                        </figure>
                    </a>
                </div>
                <!-- Image Gallery end -->
            </div>
            @endforeach
        </div>
        <!-- gallery section end -->
    </div>
</div>
<!-- Photo Gallery Section End -->

@endsection

@section('page_script')
@endsection