@extends('frontEnd.layout.app')
@section('title', 'About Us')
@section('body')
    <!-- Scrolling Ticker Section Start -->
    @include('frontEnd.component.scrollingService',[ 'services' => $services ])
    <!-- Scrolling Ticker Section End -->

    <!-- About Us Section Start -->
    <div class="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-5">
                    <!-- About Us Image Box Start -->
                    <div class="about-us-images wow fadeInUp">
                        <!-- About Us Image Box 1 Start -->
                        <div class="about-us-image-box-1">
                            <!-- About Us Image 1 Start -->
                            <div class="about-us-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/about-us-image-1.jpg" alt="">
                                </figure>
                            </div>
                            <!-- About Us Image 1 End -->
                        </div>
                        <!-- About Us Image Box 1 End -->

                        <!-- About Us Image Box 2 Start -->
                        <div class="about-us-image-box-2">
                            <!-- About Us Image Title Start -->
                            <div class="about-us-image-title">
                                <h2>Luxine</h2>
                            </div>
                            <!-- About Us Image Title End -->

                            <!-- About Us Image 2 Start -->
                            <div class="about-us-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/about-us-image-2.jpg" alt="">
                                </figure>
                            </div>
                            <!-- About Us Image 2 End -->
                        </div>
                        <!-- About Us Image Box 2 Start -->
                    </div>
                    <!-- About Us Images End -->
                </div>

                <div class="col-xl-7">
                    <!-- About Us Content Start -->
                    <div class="about-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">About Us</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Designing Spaces That Feel Like LUXURY Home</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">We create elegant, high end interiors that reflect comfort, sophistication, and timeless beauty turning everyday living into a luxurious experience.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Body Start -->
                        <div class="about-us-body">
                            <!-- About Us List Start -->
                            <div class="about-us-list wow fadeInUp" data-wow-delay="0.4s">
                                <ul>
                                    <li>We ensuring every project reflects both beauty.</li>
                                    <li>We create spaces that are stylish, and efficient.</li>
                                </ul>
                            </div>
                            <!-- About Us List End -->

                            <!-- About Us Item List Start -->
                            <div class="about-us-item-list wow fadeInUp" data-wow-delay="0.6s">
                                <!-- About Us Item Start -->
                                <div class="about-us-item">
                                    <div class="about-us-item-header">
                                        <div class="about-us-item-title">
                                            <h3>Our Mission</h3>
                                        </div>
                                        <div class="icon-box">
                                            <img src="{{ asset('/Frontend') }}/images/icon-about-item-1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="about-us-item-content">
                                        <p>Our mission is to craft refined, elegant & functional living space that redefine.</p>
                                        <ul>
                                            <li>To Deliver Thoughtfully Crafted and Spaces</li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- About Us Item End -->

                                <!-- About Us Item Start -->
                                <div class="about-us-item">
                                    <div class="about-us-item-header">
                                        <div class="about-us-item-title">
                                            <h3>Our Vision</h3>
                                        </div>
                                        <div class="icon-box">
                                            <img src="{{ asset('/Frontend') }}/images/icon-about-item-2.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="about-us-item-content">
                                        <p>Our vision is to become a trusted leader in architecture & interior design.</p>
                                        <ul>
                                            <li>To Redefine Modern Living Through Design</li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- About Us Item End -->
                            </div>
                            <!-- About Us Item List End -->
                        </div>
                        <!-- About Us Body End -->

                        <!-- About Us Footer Start -->
                        <div class="about-us-footer wow fadeInUp" data-wow-delay="0.8s">
                            <!-- About Us Button Start -->
                            <div class="about-us-btn">
                                <a href="{{ route('contact') }}" class="btn-default">Contact now</a>
                            </div>
                            <!-- About Us Button End -->

                            <!-- Section Footer Text Start -->
                            <div class="section-footer-text section-satisfy-img">
                                <!-- Satisfy Client Images Start -->
                                <div class="satisfy-client-images">
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="{{ asset('/Frontend') }}/images/author-1.jpg" alt="">
                                        </figure>
                                    </div>
                                    <div class="satisfy-client-image add-more">
                                        <img src="{{ asset('/Frontend') }}/images/icon-phone-white.svg" alt="">
                                    </div>
                                </div>
                                <!-- Satisfy Client Images End -->
                                <p>Let's make something great work together. <a href="{{ route('contact') }}">Get Free Quote</a></p>
                            </div>
                            <!-- Section Footer Text End -->
                        </div>
                        <!-- About Us Footer End -->
                    </div>
                    <!-- About Us Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    <!-- What We Do Section Start -->
    <div class="what-we-do">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">What We Do</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Crafting Architecture and Interiors With Purpose</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- What We Do Boxes Start -->
                    <div class="what-we-do-boxes">
                        <!-- What We Item List Start -->
                        <div class="what-we-item-list order-1">
                            <!-- What We Item Start -->
                            <div class="what-we-item wow fadeInUp">
                                <div class="icon-box">
                                    <img src="{{ asset('/Frontend') }}/images/icon-what-we-do-1.svg" alt="">
                                </div>
                                <div class="what-we-item-content">
                                    <h3>Innovative Architectural Design</h3>
                                    <p>We design buildings that are not just functional but also visually striking & timeless.</p>
                                    <ul>
                                        <li>Custom building solutions combining aesthetics</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- What We Item End -->

                            <!-- What We Item Start -->
                            <div class="what-we-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box">
                                    <img src="{{ asset('/Frontend') }}/images/icon-what-we-do-2.svg" alt="">
                                </div>
                                <div class="what-we-item-content">
                                    <h3>3D Visualization & Planning</h3>
                                    <p>We provide realistic 3D models and visual plans that let you experience your space before.</p>
                                    <ul>
                                        <li>Realistic 3D models for precise design clarity</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- What We Item End -->
                        </div>
                        <!-- What We Item List End -->

                        <!-- What We Image Box Start -->
                        <div class="what-we-image-box order-xl-2 order-3">
                            <!-- What We Image Box-1 Start -->
                            <div class="what-we-image-box-1">
                                <!-- What We Image Start -->
                                <div class="what-we-image">
                                    <figure class="image-anime">
                                        <img src="{{ asset('/Frontend') }}/images/what-we-do-image-1.jpg" alt="">
                                    </figure>
                                </div>
                                <!-- What We Image End -->
                            </div>
                            <!-- What We Image Box-1 End -->

                            <!-- What We Image Box-2 Start -->
                            <div class="what-we-image-box-2">
                                <!-- Contact Us Circle Start -->
                                <div class="contact-us-circle">
                                    <a href="{{ route('contact') }}">
                                        <img src="{{ asset('/Frontend') }}/images/contact-us-circle.svg" alt="">
                                    </a>
                                </div>
                                <!-- Contact Us Circle End -->

                                <!-- What We Image Start -->
                                <div class="what-we-image">
                                    <figure class="image-anime">
                                        <img src="{{ asset('/Frontend') }}/images/what-we-do-image-2.jpg" alt="">
                                    </figure>
                                </div>
                                <!-- What We Image End -->
                            </div>
                            <!-- What We Image Box-1 End -->
                        </div>
                        <!-- What We Image Box End -->

                        <!-- What We Item List Start -->
                        <div class="what-we-item-list order-xl-3 order-2">
                            <!-- What We Item Start -->
                            <div class="what-we-item wow fadeInUp">
                                <div class="icon-box">
                                    <img src="{{ asset('/Frontend') }}/images/icon-what-we-do-3.svg" alt="">
                                </div>
                                <div class="what-we-item-content">
                                    <h3>Bespoke Interior Design</h3>
                                    <p>From furniture layouts to lighting schemes craft spaces that are personalized, and inspiring.</p>
                                    <ul>
                                        <li>Personalized interiors blending elegance & style</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- What We Item End -->

                            <!-- What We Item Start -->
                            <div class="what-we-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box">
                                    <img src="{{ asset('/Frontend') }}/images/icon-what-we-do-4.svg" alt="">
                                </div>
                                <div class="what-we-item-content">
                                    <h3>Comprehensive Project Manage</h3>
                                    <p>We oversee every aspect of your project, ensuring seamless coordination.</p>
                                    <ul>
                                        <li>Seamless coordination from concept completion</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- What We Item End -->
                        </div>
                        <!-- What We Item List End -->
                    </div>
                    <!-- What We Do Boxes End -->
                </div>
            </div>
        </div>
    </div>
    <!-- What We Do Section End -->

    <!-- Why Choose Us Section Start -->
    <div class="why-choose-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <!-- Why Choose Content Start -->
                    <div class="why-choose-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Why Choose Us</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Your Trusted Partner From Start to Finish</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">We guide you through the design journey with transparency, professionalism, and personalized service, ensuring a smooth, enjoyable, and stress-free process.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Why Choose Items List Start -->
                        <div class="why-choose-items-list wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Why Choose Item Start -->
                            <div class="why-choose-item">
                                <div class="icon-box">
                                    <img src="{{ asset('/Frontend') }}/images/icon-why-choose-us-item.svg" alt="">
                                </div>
                                <div class="why-choose-item-content">
                                    <h3>Expertise You Can Trust</h3>
                                    <p>With years of experience and a team of skilled professionals, we deliver innovative, functional, and beautifully crafted spaces that exceed expectations.</p>
                                </div>
                            </div>
                            <!-- Why Choose Item End -->
                        </div>
                        <!-- Why Choose Items List End -->

                        <!-- Why Choose Progress List Start -->
                        <div class="why-choose-progress-list">
                            <!-- Skills Progress Bar Start -->
                            <div class="skills-progress-bar">
                                <!-- Skill Item Start -->
                                <div class="skillbar" data-percent="85%">
                                    <div class="skill-data">
                                        <div class="skill-title">Residential Design</div>
                                        <div class="skill-no">85%</div>
                                    </div>
                                    <div class="skill-progress">
                                        <div class="count-bar"></div>
                                    </div>
                                </div>
                                <!-- Skill Item End -->
                            </div>
                            <!-- Skills Progress Bar End -->

                            <!-- Skills Progress Bar Start -->
                            <div class="skills-progress-bar">
                                <!-- Skill Item Start -->
                                <div class="skillbar" data-percent="95%">
                                    <div class="skill-data">
                                        <div class="skill-title">Space Planning & Layout</div>
                                        <div class="skill-no">95%</div>
                                    </div>
                                    <div class="skill-progress">
                                        <div class="count-bar"></div>
                                    </div>
                                </div>
                                <!-- Skill Item End -->
                            </div>
                            <!-- Skills Progress Bar End -->
                        </div>
                        <!-- Why Choose Progress List End -->

                        <!-- Why Choose Button Start -->
                        <div class="why-choose-btn wow fadeInUp" data-wow-delay="0.6s">
                            <a href="{{ route('contact') }}" class="btn-default">Get in Touch</a>
                        </div>
                        <!-- Why Choose Button End -->
                    </div>
                    <!-- Why Choose Content End -->
                </div>

                <div class="col-xl-6">
                    <!-- Why Choose Image Box Start -->
                    <div class="why-choose-images wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Why Choose Image Box 1 Start -->
                        <div class="why-choose-image-box-1">
                            <!-- Contact Us Circle Start -->
                            <div class="contact-us-circle">
                                <a href="{{ route('contact') }}">
                                    <img src="{{ asset('/Frontend') }}/images/contact-us-circle.svg" alt="">
                                </a>
                            </div>
                            <!-- Contact Us Circle End -->

                            <!-- Why Choose Image 1 Start -->
                            <div class="why-choose-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/why-choose-image-1.jpg" alt="">
                                </figure>
                            </div>
                            <!-- Why Choose Image 1 End -->
                        </div>
                        <!-- Why Choose Image Box 1 End -->

                        <!-- Why Choose Image Box 2 Start -->
                        <div class="why-choose-image-box-2">
                            <!-- Why Choose Image 2 Start -->
                            <div class="why-choose-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/why-choose-image-2.jpg" alt="">
                                </figure>
                            </div>
                            <!-- Why Choose Image 2 End -->

                            <!-- Why Choose Counter Box Start -->
                            <div class="why-choose-counter-box">
                                <h2><span class="counter">5000</span>+</h2>
                                <h3>Hours of Design Work</h3>
                            </div>
                            <!-- Why Choose Counter Box End -->
                        </div>
                        <!-- Why Choose Image Box 2 End -->
                    </div>
                    <!-- Why Choose Image Box End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.8s">
                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img src="{{ asset('/Frontend') }}/images/icon-phone-white.svg" alt="">
                            </div>
                        </div>
                        <!-- Satisfy Client Images End -->
                        <p>Let's make something great work together. <a href="{{ route('contact') }}">Get Free Quote</a></p>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us Section End -->

    <!-- Our Features Section Start -->
    <div class="our-features">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-7">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our Features</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Creating Functional, Stylish, & Timeless Spaces</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-5">
                    <!-- Feature Counter List Start -->
                    <div class="feature-counter-list wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Feature Counter Item Start -->
                        <div class="feature-counter-item">
                            <h2><span class="counter">100</span>+</h2>
                            <h3>Commercial & Corporate Spaces Designed</h3>
                        </div>
                        <!-- Feature Counter Item End -->

                        <!-- Feature Counter Item Start -->
                        <div class="feature-counter-item">
                            <h2><span class="counter">120</span>+</h2>
                            <h3>Happy Clients Across industries</h3>
                        </div>
                        <!-- Feature Counter Item End -->
                    </div>
                    <!-- Feature Counter List End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-6">
                    <!-- Feature Video Box Start -->
                    <div class="feature-video-box wow fadeInUp">
                        <!-- Feature Image Start -->
                        <div class="feature-image">
                            <figure>
                                <img src="{{ asset('/Frontend') }}/images/our-features-image.jpg" alt="">
                            </figure>
                        </div>
                        <!-- Feature Image End -->

                        <!-- Watch Our Video Circle Start -->
                        <div class="watch-our-video-circle">
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">
                                <img src="{{ asset('/Frontend') }}/images/watch-our-video-circle.svg" alt="">
                            </a>
                        </div>
                        <!-- Watch Our Video Circle End -->
                    </div>
                    <!-- Feature Video Box End -->
                </div>

                <div class="col-xl-6">
                    <!-- Feature Item List Start -->
                    <div class="feature-item-list">
                        <!-- Feature Item Start -->
                        <div class="feature-item wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Feature Item Header Start -->
                            <div class="feature-item-header">
                                <div class="icon-box">
                                    <img src="{{ asset('/Frontend') }}/images/icon-our-features-1.svg" alt="">
                                </div>

                                <div class="feature-item-content">
                                    <h3>Cutting Edge Technology</h3>
                                    <p>Utilizing the latest software for 3D model, virtual walkthroughs.</p>
                                </div>
                            </div>
                            <!-- Feature Item Header End -->

                            <!-- Feature Item Body Start -->
                            <div class="feature-item-body">
                                <ul>
                                    <li>3D model for precise planning</li>
                                </ul>
                            </div>
                            <!-- Feature Item Body End -->
                        </div>
                        <!-- Feature Item End -->

                        <!-- Feature Item Start -->
                        <div class="feature-item wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Feature Item Header Start -->
                            <div class="feature-item-header">
                                <div class="icon-box">
                                    <img src="{{ asset('/Frontend') }}/images/icon-our-features-2.svg" alt="">
                                </div>

                                <div class="feature-item-content">
                                    <h3>Timely Project Delivery</h3>
                                    <p>Our project management ensures that all timelines are met.</p>
                                </div>
                            </div>
                            <!-- Feature Item Header End -->

                            <!-- Feature Item Body Start -->
                            <div class="feature-item-body">
                                <ul>
                                    <li>Premium 3D visuals and mood</li>
                                </ul>
                            </div>
                            <!-- Feature Item Body End -->
                        </div>
                        <!-- Feature Item End -->
                    </div>
                    <!-- Feature Item List End -->
                </div>

                <div class="col-lg-12">
                    <!-- Our Feature Footer Start -->
                    <div class="our-feature-footer wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Our Feature Footer List Start -->
                        <div class="our-feature-footer-list">
                            <ul>
                                <li>Modern Architecture</li>
                                <li>Innovative Solutions</li>
                                <li>Sustainable Architecture</li>
                                <li>Commercial Architecture</li>
                            </ul>
                        </div>
                        <!-- Our Feature Footer List End -->

                        <!-- Section Footer Text Start -->
                        <div class="section-footer-text section-satisfy-img">
                            <!-- Satisfy Client Images Start -->
                            <div class="satisfy-client-images">
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="{{ asset('/Frontend') }}/images/author-1.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="satisfy-client-image add-more">
                                    <img src="{{ asset('/Frontend') }}/images/icon-phone-white.svg" alt="">
                                </div>
                            </div>
                            <!-- Satisfy Client Images End -->
                            <p>Let's make something great work together. <a href="{{ route('contact') }}">Get Free Quote</a></p>
                        </div>
                        <!-- Section Footer Text End -->
                    </div>
                    <!-- Our Feature Footer End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Features Section End -->

    <!-- How It Works Section Start-->
    <div class="how-it-works">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">How It Works</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Transforming Your Ideas Into Stunning Spaces</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>From initial consultation to final execution, our structured design process ensures every project is handled with creativity, precision, and attention to detail.</p>
                        </div>
                        <!-- Section Title Content End -->

                        <!-- Section Button Start -->
                        <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="{{ route('contact') }}" class="btn-default">Contact Us</a>
                        </div>
                        <!-- Section Button End -->
                    </div>
                    <!-- Section Content Button End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <!-- How Works Item Start -->
                    <div class="how-works-item wow fadeInUp">
                        <div class="icon-box">
                            <img src="{{ asset('/Frontend') }}/images/icon-how-works-item-1.svg" alt="">
                        </div>
                        <div class="how-works-item-body">
                            <div class="how-works-item-content">
                                <h3>Consultation</h3>
                                <p>We begin by understanding your life style, preferences, & goals.</p>
                                <ul>
                                    <li>Capturing Your Unique Vision</li>
                                    <li>Assessing Space</li>
                                </ul>
                            </div>
                            <div class="how-works-item-no">
                                <h2>01</h2>
                            </div>
                        </div>
                    </div>
                    <!-- How Works Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- How Works Item Start -->
                    <div class="how-works-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="icon-box">
                            <img src="{{ asset('/Frontend') }}/images/icon-how-works-item-2.svg" alt="">
                        </div>
                        <div class="how-works-item-body">
                            <div class="how-works-item-content">
                                <h3>Concept Development</h3>
                                <p>Our team creates mood boards, layout sketches, etc.</p>
                                <ul>
                                    <li>Visualizing the Final Space in 3D</li>
                                    <li>Integrating Functionality</li>
                                </ul>
                            </div>
                            <div class="how-works-item-no">
                                <h2>02</h2>
                            </div>
                        </div>
                    </div>
                    <!-- How Works Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- How Works Item Start -->
                    <div class="how-works-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="icon-box">
                            <img src="{{ asset('/Frontend') }}/images/icon-how-works-item-3.svg" alt="">
                        </div>
                        <div class="how-works-item-body">
                            <div class="how-works-item-content">
                                <h3>Design Execution</h3>
                                <p>From material selection to furniture, lighting, and décor.</p>
                                <ul>
                                    <li>Ensuring Functional Excellence</li>
                                    <li>Managing Timelines</li>
                                </ul>
                            </div>
                            <div class="how-works-item-no">
                                <h2>03</h2>
                            </div>
                        </div>
                    </div>
                    <!-- How Works Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- How Works Item Start -->
                    <div class="how-works-item wow fadeInUp" data-wow-delay="0.6s">
                        <div class="icon-box">
                            <img src="{{ asset('/Frontend') }}/images/icon-how-works-item-4.svg" alt="">
                        </div>
                        <div class="how-works-item-body">
                            <div class="how-works-item-content">
                                <h3>Final Reveal</h3>
                                <p>We conduct a final walkthrough to ensure everything meets.</p>
                                <ul>
                                    <li>Client Walkthrough & Feedback</li>
                                    <li>Presenting the Space</li>
                                </ul>
                            </div>
                            <div class="how-works-item-no">
                                <h2>04</h2>
                            </div>
                        </div>
                    </div>
                    <!-- How Works Item End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img src="{{ asset('/Frontend') }}/images/icon-phone-white.svg" alt="">
                            </div>
                        </div>
                        <!-- Satisfy Client Images End -->
                        <p>Let's make something great work together. <a href="{{ route('contact') }}">Get Free Quote</a></p>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- How It Works Section End-->

    <!-- CTA Box Section Start -->
    <div class="cta-box dark-section parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <!-- CTA Box Content Start -->
                    <div class="cta-box-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Contact Us Today!</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Connect With Our Design Experts Instantly</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Whether you're planning a new build, renovating your space, or looking for expert design guidance, our team is here to help.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- CTA Button Start -->
                        <div class="cta-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="{{ route('contact') }}" class="btn-default">Contact Us</a>
                        </div>
                        <!-- CTA Button End -->
                    </div>
                    <!-- CTA Box Content End -->
                </div>

                <div class="col-xl-6">
                    <!-- CTA Client Box Start -->
                    <div class="cta-client-box wow fadeInUp" data-wow-delay="0.6s">
                        <h3>Seamless Collaboration With Our Design Team</h3>

                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/author-2.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/author-3.jpg" alt="">
                                </figure>
                            </div>

                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/author-4.jpg" alt="">
                                </figure>
                            </div>

                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/author-5.jpg" alt="">
                                </figure>
                            </div>
                        </div>
                        <!-- Satisfy Client Images End -->

                        <p>Experience a truly collaborative design journey where your vision meets.</p>
                    </div>
                    <!-- CTA Client Box End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- CTA Item List Start -->
                    <div class="cta-item-list">
                        <!-- CTA Item Start -->
                        <div class="cta-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{ asset('/Frontend') }}/images/icon-cta-1.svg" alt="">
                            </div>
                            <div class="cta-item-content">
                                <h3>Prompt and Dedicated Support for Every Client Inquiry</h3>
                            </div>
                        </div>
                        <!-- CTA Item End -->

                        <!-- CTA Item Start -->
                        <div class="cta-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{ asset('/Frontend') }}/images/icon-cta-2.svg" alt="">
                            </div>
                            <div class="cta-item-content">
                                <h3>Personalized Expert Consultation to Bring Your Vision to Life</h3>
                            </div>
                        </div>
                        <!-- CTA Item End -->

                        <!-- CTA Item Start -->
                        <div class="cta-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{ asset('/Frontend') }}/images/icon-cta-3.svg" alt="">
                            </div>
                            <div class="cta-item-content">
                                <h3>Seamless Assistance Throughout Your Entire Design Journey</h3>
                            </div>
                        </div>
                        <!-- CTA Item End -->
                    </div>
                    <!-- CTA Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- CTA Box Section End -->

    <!-- Our Team Section Start -->
    <div class="our-team">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our Expert Team</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Creative Minds You Trust</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2em">Our team brings together innovative thinkers and skilled professionals dedicated to crafting spaces that reflect your style and enhance your everyday living.</p>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp">
                        <!-- team Item Image Start -->
                        <div class="team-item-image">
                            <a href="team-single.html" data-cursor-text="View">
                                <figure>
                                    <img src="{{ asset('/Frontend') }}/images/team-1.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- team Item Image End -->

                        <!-- Team Item Body Start -->
                        <div class="team-item-body">
                            <!-- Team Item Content Start -->
                            <div class="team-item-content">
                                <h2><a href="team-single.html">Brooklyn Simmons</a></h2>
                                <p>Interior Design Assistant</p>
                            </div>
                            <!-- Team Item Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Item Body End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.2s">
                        <!-- team Item Image Start -->
                        <div class="team-item-image">
                            <a href="team-single.html" data-cursor-text="View">
                                <figure>
                                    <img src="{{ asset('/Frontend') }}/images/team-2.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- team Item Image End -->

                        <!-- Team Item Body Start -->
                        <div class="team-item-body">
                            <!-- Team Item Content Start -->
                            <div class="team-item-content">
                                <h2><a href="team-single.html">Kathryn Murphy</a></h2>
                                <p>Lead Architect</p>
                            </div>
                            <!-- Team Item Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Item Body End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.4s">
                        <!-- team Item Image Start -->
                        <div class="team-item-image">
                            <a href="team-single.html" data-cursor-text="View">
                                <figure>
                                    <img src="{{ asset('/Frontend') }}/images/team-3.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- team Item Image End -->

                        <!-- Team Item Body Start -->
                        <div class="team-item-body">
                            <!-- Team Item Content Start -->
                            <div class="team-item-content">
                                <h2><a href="team-single.html">Darrell Steward</a></h2>
                                <p>Senior Interior Designer</p>
                            </div>
                            <!-- Team Item Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Item Body End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.6s">
                        <!-- team Item Image Start -->
                        <div class="team-item-image">
                            <a href="team-single.html" data-cursor-text="View">
                                <figure>
                                    <img src="{{ asset('/Frontend') }}/images/team-4.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- team Item Image End -->

                        <!-- Team Item Body Start -->
                        <div class="team-item-body">
                            <!-- Team Item Content Start -->
                            <div class="team-item-content">
                                <h2><a href="team-single.html">Jerome Bell</a></h2>
                                <p>Project Manager</p>
                            </div>
                            <!-- Team Item Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Item Body End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('/Frontend') }}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img src="{{ asset('/Frontend') }}/images/icon-phone-white.svg" alt="">
                            </div>
                        </div>
                        <!-- Satisfy Client Images End -->
                        <p>Experience design where vision and precision come together beautifully - <a href="team.html">Meat Our Team</a></p>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Team Section End -->

    <!-- Our Faqs Section Start -->
    @include('frontEnd.component.faqsSection',[ 'faqs' => $faqs , 'aboutSetting' => $aboutSetting ])
    <!-- Our Faqs Section End -->

    <!-- Our Testimonials Section Start -->
    @include('frontEnd.component.testimonialsSection',['testimonials' => $testimonials])
    <!-- Our Testimonials Section End -->
@endsection
