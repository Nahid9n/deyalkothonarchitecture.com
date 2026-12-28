@extends('frontEnd.layout.app')
@section('title', 'Our Services')
@section('body')
    <!-- Page Header Section Start -->
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">OUR SERVICES</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{route('home')}}">home</a>
                                </li>
                                <li class="breadcrumb-item">Services</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Section End -->

    <!-- Scrolling Ticker Section Start -->
    @include('frontEnd.component.scrollingService',[ 'services' => $services ])
    <!-- Scrolling Ticker Section End -->

    <!-- Page Services Start -->
    <div class="page-services">
        <div class="container">
            <div class="row service-item-list">
                    @foreach($services as $service)
                    <div class="col-xl-3 col-md-6">
                        @include('frontEnd.component.serviceCard',[ 'service' => $service ])
                    </div>
                    @endforeach
            </div>
        </div>
    </div>
    <!-- Page Services End -->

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
                            <p>Let's make something great work together. <a href="contact.html">Get Free Quote</a></p>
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
                            <a href="contact.html" class="btn-default">Contact Us</a>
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
                        <p>Let's make something great work together. <a href="contact.html">Get Free Quote</a></p>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- How It Works Section End-->

    <!-- Our Faqs Section Start -->
    @include('frontEnd.component.faqsSection',[ 'faqs' => $faqs , 'aboutSetting' => $aboutSetting ])
    <!-- Our Faqs Section End -->

    <!-- Our Testimonials Section Start -->
    @include('frontEnd.component.testimonialsSection',['testimonials' => $testimonials])

    <!-- Our Testimonials Section End -->
@endsection
