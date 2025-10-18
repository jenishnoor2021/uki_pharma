<div class="container">
    <div class="row">
        <div class="col-lg-4">
            <!-- About Footer Start -->
            <div class="about-footer">
                <!-- Footer Logo Start -->
                <div class="footer-logo logo-with-text">
                    <img src="{{ asset('front_assets/images/logo.png') }}" alt="footer logo" loading="lazy">
                    <!-- <span><span style="color: #02497f;">UKI Pharma and</span><br> Medical Devices Limited</span> -->
                </div>
                <!-- Footer Logo End -->

                <!-- About Footer Content Start -->
                <!-- <div class="about-footer-content">
                            <p>Our website serves as a comprehensive hub for researchers, institutions, and partners.</p>
                        </div>            -->
                <!-- About Footer Content End -->

                <ul class="social_media">
                    <li class="social_item">
                        <a href="#"><i class="fa-brands fa-linkedin-in"></i>Linkedin</a>
                    </li>
                </ul>
            </div>
            <!-- About Footer End -->
        </div>

        <div class="col-lg-4">
            <!-- Footer Links Box Start -->
            <div class="footer-links-box">
                <!-- Footer Links Start -->
                <div class="footer-links col-lg-6 col-md-12">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="{{URL::to('/')}}">Home</a></li>
                        <li><a href="{{URL::to('/about')}}">About us</a></li>
                        <li><a href="{{URL::to('/services')}}">Services</a></li>
                        <li><a href="{{URL::to('/gallerys')}}">Gallery</a></li>
                        <li><a href="{{URL::to('/contact')}}">contact us</a></li>
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>
            <!-- Footer Links Box End -->
        </div>

        <div class="col-lg-3 col-md-5">
            <!-- Footer Working Hour Box Start -->
            <div class="footer-working-hour-box footer-links">
                <h3>Contact Information</h3>
                <ul>
                    <li><i class="fa-solid fa-location-dot" style="line-height: 27px;"></i><span>UKI Pharma and Medical Devices Limited. Devonshire House, 582 Honeypot Lane, Stanmore, London, HA7 1JS, United Kingdom.</span></li>
                    <li style="text-transform: unset;"><i class="fa-solid fa-envelope" style="line-height: 27px;"></i><span><a href="mailto:admin@ukipmd.co.uk">admin@ukipmd.co.uk</a></span></li>
                    <li><i class="fa-solid fa-phone" style="line-height: 27px;"></i><span><a href="tel:00442087325454">Office: 00442087325454</a><br><a href="tel:00447440028239">Mobile: 00447440028239</a></span></li>
                </ul>
            </div>
            <!-- Footer Working Hour Box End -->
        </div>

        <div class="col-lg-12">
            <!-- Footer Copyright Start -->
            <div class="footer-copyright-text">
                <p>Copyright © <?= date('Y') ?> UKI Pharma & Medical Devices Limited All Rights Reserved.</p>
            </div>
            <!-- Footer Copyright End -->
        </div>
    </div>
</div>