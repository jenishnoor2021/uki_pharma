<!-- Page Header Start -->
<div class="page-header parallaxie">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-header-box">
          <h1 class="text-anime-style-3" data-cursor="-opaque">
            {{ $title ?? 'Home' }}
          </h1>
          @if(!empty($breadcrumbs))
          <nav class="wow fadeInUp">
            <ol class="breadcrumb">
              @foreach ($breadcrumbs as $breadcrumb)
              @if (!$loop->last)
              <li class="breadcrumb-item">
                @if (!empty($breadcrumb['url']))
                <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                @else
                {{ $breadcrumb['label'] }}
                @endif
                <i class="fa-light fa-chevron-right"></i>
              </li>
              @else
              <li class="breadcrumb-item active" aria-current="page">
                {{ $breadcrumb['label'] }}
              </li>
              @endif
              @endforeach
            </ol>
          </nav>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Page Header End -->