<div class="col-lg-4">
  <div class="page-single-sidebar">
    <div class="page-category-list wow fadeInUp">
      <h3>Explore Core Services</h3>
      <ul>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('qualified-person') ? 'active' : '' }}" href="{{ route('site.qualified-person') }}">
            Qualified Person (QP)
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('rp-rpi') ? 'active' : '' }}" href="{{ route('site.rp-rpi') }}">
            RP & RPi
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('mia') ? 'active' : '' }}" href="{{ route('site.mia') }}">
            MIA
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('wda-gdp') ? 'active' : '' }}" href="{{ route('site.wda-gdp') }}">
            WDA/GDP
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('gmp-gdp-compliance-remediation') ? 'active' : '' }}" href="{{ route('site.gmp-gdp-compliance-remediation') }}">
            GMP, GDP, Compliance and Remediation
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('regulatory') ? 'active' : '' }}" href="{{ route('site.regulatory') }}">
            Regulatory
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('pharmacovigilance') ? 'active' : '' }}" href="{{ route('site.pharmacovigilance') }}">
            Pharmacovigilance
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('licencing') ? 'active' : '' }}" href="{{ route('site.licencing') }}">
            Licencing
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('product-development-co-development') ? 'active' : '' }}" href="{{ route('site.product-development-co-development') }}">
            Product Development / Co-Development
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('gmp-gdp-iso-auditing') ? 'active' : '' }}" href="{{ route('site.gmp-gdp-iso-auditing') }}">
            GMP, GDP and ISO 13485 Lead Auditing
          </a>
        </li>
      </ul>
    </div>

    <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s">
      <div class="sidebar-cta-logo">
        <img src="{{ asset('front_assets/images/logo.png') }}" alt="" loading="lazy">
      </div>
      <div class="sidebar-cta-content">
        <p>Partner with us to drive innovation and shape a healthier future.</p>
        <a href="{{ route('site.contact') }}" class="btn-default btn-highlighted">Contact Us</a>
      </div>
    </div>
  </div>
</div>