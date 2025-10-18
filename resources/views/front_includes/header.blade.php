<div class="header-sticky">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- Logo Start -->
            <a class="navbar-brand logo-with-text" href="{{URL::to('/')}}">
                <img src="{{ asset('front_assets/images/logo.png') }}" alt="Logo" loading="lazy">
                <span style="color: #02497f;">UKI Pharma and Medical Devices Limited</span>
            </a>
            <!-- Logo End -->

            <!-- Main Menu Start -->
            <div class="collapse navbar-collapse main-menu" style="justify-content: flex-end;">
                <!-- Header Btn Start -->
                <div class="header-btn">
                    <a href="{{URL::to('/medical-enquiries')}}" class="btn-default btn-highlighted contact-btn">Medical Enquiries</a>
                    <a href="{{URL::to('/portal-login')}}" class="btn-default btn-highlighted">Portal Login</a>
                </div>
                <!-- Header Btn End -->
            </div>
            <!-- Main Menu End -->
            <div class="navbar-toggle"></div>
        </div>
    </nav>
    <div class="responsive-menu"></div>
    <!-- Main Menu Start -->
    <div class="collapse navbar-collapse main-menu show bottom-bar">
        <div class="nav-menu-wrapper">
            <!-- Main Menu Start -->
            <ul class="navbar-nav mr-auto" id="menu">
                <li class="nav-item"><a class="nav-link" href="{{URL::to('/')}}">Home</a>
                </li>
                <li class="nav-item submenu">
                    <a class="nav-link" href="#">About Us</a>
                    <ul>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/about')}}">Our Company</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/our-management')}}">Our Management</a></li>
                    </ul>
                </li>
                <li class="nav-item submenu">
                    <a class="nav-link" href="{{URL::to('/services')}}">Services</a>
                    <ul>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/qualified-person')}}">Qualified Person (QP)</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/rp-rpi')}}">RP & RPi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/mia')}}">MIA</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/wda-gdp')}}">WDA/GDP</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/gmp-gdp-compliance-remediation')}}">GMP, GDP, Compliance and Remediation</a></li>
                        <li class="nav-item submenu">
                            <a class="nav-link" href="{{URL::to('/regulatory')}}">Regulatory</a>
                            <ul>
                                <li class="nav-item"><a class="nav-link" href="{{ route('site.regulatory') }}#end-to-end-regulatory">End-to-End Regulatory Strategy to Product Launch</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('site.regulatory') }}#post-marketing-regulatory">Post-Marketing Support & Lifecycle Management</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/pharmacovigilance')}}">Pharmacovigilance</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/licencing')}}">Licencing</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/product-development-co-development')}}">Product Development/Co- Development</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{URL::to('/gmp-gdp-iso-auditing')}}">GMP, GDP and ISO 13485 Lead Auditing</a></li>
                    </ul>
                </li>
                <li class="nav-item submenu">
                    <a class="nav-link" href="#">Our Products</a>
                    <ul>
                        <li class="nav-item"><a class="nav-link" href="#">Pharmaceutical</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Medical Devices</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Veterinary</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Food Supplement</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="{{URL::to('/gallerys')}}">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="{{URL::to('/careers')}}">Career</a></li>
                <li class="nav-item"><a class="nav-link" href="{{URL::to('/contact')}}">Contact Us</a></li>
            </ul>
            <!-- Main Menu End -->
        </div>
    </div>
    <!-- Main Menu End -->
</div>