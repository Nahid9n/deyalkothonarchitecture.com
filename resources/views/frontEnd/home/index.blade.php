@extends('frontEnd.layout.app')

@section('title', 'Home Page')

@section('body')
    <!-- Hero Section Start -->
    <div class="hero dark-section parallaxie" style="background-image: url('{{$slider->image}}');">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Hero Content Start -->
                    <div class="hero-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp"> {{$slider->heading_top}}</h3>
                            <h1 class="text-anime-style-3" data-cursor="-opaque"> {{ $slider->heading_one }}</h1>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">{!! $slider->description !!}</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Hero Body Start -->
                        <div class="hero-body wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Hero Button Start -->
                            <div class="hero-btn">
                                <a href="{{ $slider->button_one_url ? $slider->button_one_url : ''}}" class="btn-default">{{ $slider->button_one ?? 'Get Free Quote' }}</a>
                            </div>
                            <!-- Hero Button End -->

                            <!-- Video Play Button Start -->
                            <div class="video-play-button">
                                <a href="{{ $slider->button_two_url ? $slider->button_two_url : 'https://www.youtube.com/watch?v=Y-x0efG1seA'}}" class="popup-video" data-cursor-text="Play">
                                    <i class="fa-solid fa-play"></i>
                                </a>
                                <p>{{$slider->button_two ?? 'Watch Our Video'}}</p>
                            </div>
                            <!-- Video Play Button End -->
                        </div>
                        <!-- Hero Body End -->
                    </div>
                    <!-- Hero Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->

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
                                    <img src="{{asset('/Frontend/')}}/images/about-us-image-1.jpg" alt="">
                                </figure>
                            </div>
                            <!-- About Us Image 1 End -->
                        </div>
                        <!-- About Us Image Box 1 End -->

                        <!-- About Us Image Box 2 Start -->
                        <div class="about-us-image-box-2">
                            <!-- About Us Image Title Start -->
                            <div class="about-us-image-title">
                                <h2>DeyalKothon</h2>
                            </div>
                            <!-- About Us Image Title End -->

                            <!-- About Us Image 2 Start -->
                            <div class="about-us-image">
                                <figure class="image-anime">
                                    <img src="{{asset('/Frontend/')}}/images/about-us-image-2.jpg" alt="">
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
                                            <img src="{{asset('/Frontend/')}}/images/icon-about-item-1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="about-us-item-content">
                                        <p>{{$aboutSetting->mission_text}}</p>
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
                                            <img src="{{asset('/Frontend/')}}/images/icon-about-item-2.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="about-us-item-content">
                                        <p>{{$aboutSetting->vision_text}}</p>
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
                                <a href="about.html" class="btn-default">More About Us</a>
                            </div>
                            <!-- About Us Button End -->

                            <!-- Section Footer Text Start -->
                            <div class="section-footer-text section-satisfy-img">
                                <!-- Satisfy Client Images Start -->
                                <div class="satisfy-client-images">
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="{{asset('/Frontend/')}}/images/author-1.jpg" alt="">
                                        </figure>
                                    </div>
                                    <div class="satisfy-client-image add-more">
                                        <img src="{{asset('/Frontend/')}}/images/icon-phone-white.svg" alt="">
                                    </div>
                                </div>
                                <!-- Satisfy Client Images End -->
                                <p>Let's make something great work together. <a href="contact.html">Get Free Quote</a></p>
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

    <!-- Our Services Section Start -->
    <div class="our-services">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our Services</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Expert Design Service That Shape Beautiful Spaces</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>We provide end-to-end architectural and interior design solutions focused on enhancing aesthetics, improving functionality, and bringing your ideas to life.</p>
                        </div>
                        <!-- Section Title Content End -->

                        <!-- Section Button Start -->
                        <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="services.html" class="btn-default">View All Services</a>
                        </div>
                        <!-- Section Button End -->
                    </div>
                    <!-- Section Content Button End -->
                </div>
            </div>

            <div class="row service-item-list">
                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item active wow fadeInUp">
                        <!-- Service Image Start -->
                        <div class="service-item-image">
                            <img src="{{asset('/Frontend/')}}/images/service-1.jpg" alt="">
                        </div>
                        <!-- Service Image End -->

                        <!-- Service Body Start -->
                        <div class="service-item-body">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="{{asset('/Frontend/')}}/images/icon-service-item-1.svg" alt="">
                            </div>
                            <!-- Icon Box End -->

                            <!-- Service Body Content Start -->
                            <div class="service-item-body-content">
                                <!-- Service Content Start -->
                                <div class="service-item-content">
                                    <h2><a href="service-single.html">Residential Architecture</a></h2>
                                    <p>Designing modern, functional & personalized high-quality homes</p>
                                </div>
                                <!-- Service Content End -->

                                <!-- Service Readmore Button Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img src="{{asset('/Frontend/')}}/images/arrow-primary.svg" alt=""></a>
                                </div>
                                <!-- Service Readmore Button End -->
                            </div>
                            <!-- Service Body Content End -->
                        </div>
                        <!-- Service Body End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Service Image Start -->
                        <div class="service-item-image">
                            <img src="{{asset('/Frontend/')}}/images/service-1.jpg" alt="">
                        </div>
                        <!-- Service Image End -->

                        <!-- Service Body Start -->
                        <div class="service-item-body">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="{{asset('/Frontend/')}}/images/icon-service-item-2.svg" alt="">
                            </div>
                            <!-- Icon Box End -->

                            <!-- Service Body Content Start -->
                            <div class="service-item-body-content">
                                <!-- Service Content Start -->
                                <div class="service-item-content">
                                    <h2><a href="service-single.html">Commercial Architecture</a></h2>
                                    <p>Creating innovative office space & unique commercial buildings</p>
                                </div>
                                <!-- Service Content End -->

                                <!-- Service Readmore Button Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img src="{{asset('/Frontend/')}}/images/arrow-primary.svg" alt=""></a>
                                </div>
                                <!-- Service Readmore Button End -->
                            </div>
                            <!-- Service Body Content End -->
                        </div>
                        <!-- Service Body End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Service Image Start -->
                        <div class="service-item-image">
                            <img src="{{asset('/Frontend/')}}/images/service-1.jpg" alt="">
                        </div>
                        <!-- Service Image End -->

                        <!-- Service Body Start -->
                        <div class="service-item-body">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="{{asset('/Frontend/')}}/images/icon-service-item-3.svg" alt="">
                            </div>
                            <!-- Icon Box End -->

                            <!-- Service Body Content Start -->
                            <div class="service-item-body-content">
                                <!-- Service Content Start -->
                                <div class="service-item-content">
                                    <h2><a href="service-single.html">Interior Design & Styling</a></h2>
                                    <p>Curating elegant interiors with color, light, furniture & material</p>
                                </div>
                                <!-- Service Content End -->

                                <!-- Service Readmore Button Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img src="{{asset('/Frontend/')}}/images/arrow-primary.svg" alt=""></a>
                                </div>
                                <!-- Service Readmore Button End -->
                            </div>
                            <!-- Service Body Content End -->
                        </div>
                        <!-- Service Body End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                        <!-- Service Image Start -->
                        <div class="service-item-image">
                            <img src="{{asset('/Frontend/')}}/images/service-1.jpg" alt="">
                        </div>
                        <!-- Service Image End -->

                        <!-- Service Body Start -->
                        <div class="service-item-body">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="{{asset('/Frontend/')}}/images/icon-service-item-4.svg" alt="">
                            </div>
                            <!-- Icon Box End -->

                            <!-- Service Body Content Start -->
                            <div class="service-item-body-content">
                                <!-- Service Content Start -->
                                <div class="service-item-content">
                                    <h2><a href="service-single.html">Project Management</a></h2>
                                    <p>Handle the complete execution process with quality, & budget</p>
                                </div>
                                <!-- Service Content End -->

                                <!-- Service Readmore Button Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img src="{{asset('/Frontend/')}}/images/arrow-primary.svg" alt=""></a>
                                </div>
                                <!-- Service Readmore Button End -->
                            </div>
                            <!-- Service Body Content End -->
                        </div>
                        <!-- Service Body End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text wow fadeInUp" data-wow-delay="0.4s">
                        <p><span>Free</span>Discover Our Tailored Architecture & Interior Services - <a href="contact.html">Where Style Meets Structure</a></p>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Services Section End -->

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
                                    <img src="{{asset('/Frontend/')}}/images/icon-why-choose-us-item.svg" alt="">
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
                            <a href="contact.html" class="btn-default">Get in Touch</a>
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
                                <a href="contact.html">
                                    <img src="{{asset('/Frontend/')}}/images/contact-us-circle.svg" alt="">
                                </a>
                            </div>
                            <!-- Contact Us Circle End -->

                            <!-- Why Choose Image 1 Start -->
                            <div class="why-choose-image">
                                <figure class="image-anime">
                                    <img src="{{asset('/Frontend/')}}/images/why-choose-image-1.jpg" alt="">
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
                                    <img src="{{asset('/Frontend/')}}/images/why-choose-image-2.jpg" alt="">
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
                                    <img src="{{asset('/Frontend/')}}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img src="{{asset('/Frontend/')}}/images/icon-phone-white.svg" alt="">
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
    <!-- Why Choose Us Section End -->

    <!-- Intro Video Section Start -->
    <div class="intro-video-box">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-12">
                    <!-- Intro Video Start -->
                    <div class="intro-video wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Intro Image Start -->
                        <div class="intro-video-image">
                            <figure>
                                <img src="{{asset('/Frontend/')}}/images/intro-video-image.jpg" alt="">
                            </figure>
                        </div>
                        <!-- Intro Image End -->

                        <!-- Video Play Button Start -->
                        <div class="video-play-button">
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">Play</a>
                        </div>
                        <!-- Video Play Button End -->
                    </div>
                    <!-- Intro Video End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Intro Video Section End -->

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
                            <img src="{{asset('/Frontend/')}}/images/icon-how-works-item-1.svg" alt="">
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
                            <img src="{{asset('/Frontend/')}}/images/icon-how-works-item-2.svg" alt="">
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
                            <img src="{{asset('/Frontend/')}}/images/icon-how-works-item-3.svg" alt="">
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
                            <img src="{{asset('/Frontend/')}}/images/icon-how-works-item-4.svg" alt="">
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
                                    <img src="{{asset('/Frontend/')}}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img src="{{asset('/Frontend/')}}/images/icon-phone-white.svg" alt="">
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

    <!-- Our Projects Section Start -->
    <div class="our-projects dark-section">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our Projects</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Expert Design Service That Shape Beautiful Spaces</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>We provide end-to-end architectural and interior design solutions focused on enhancing aesthetics, improving functionality, and bringing your ideas to life.</p>
                        </div>
                        <!-- Section Title Content End -->

                        <!-- Section Button Start -->
                        <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="projects.html" class="btn-default">View All Projects</a>
                        </div>
                        <!-- Section Button End -->
                    </div>
                    <!-- Section Content Button End -->
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Project Slider Start -->
                    <div class="project-slider wow fadeInUp" data-wow-delay="0.2s">
                        <div class="swiper">
                            <div class="swiper-wrapper">
                                <!-- Swiper Slider Start -->
                                <div class="swiper-slide">
                                    <!-- Project Item Start -->
                                    <div class="project-item">
                                        <div class="project-item-image">
                                            <a href="project-single.html" data-cursor-text="view">
                                                <figure class="image-anime">
                                                    <img src="{{asset('/Frontend/')}}/images/our-project-image-1.jpg" alt="">
                                                </figure>
                                            </a>
                                        </div>
                                        <div class="project-item-content">
                                            <h2><a href="project-single.html">Luxe Penthouse Makeover</a></h2>
                                            <ul>
                                                <li>Luxury Interiors</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Project Item End -->
                                </div>
                                <!-- Swiper Slider End -->

                                <!-- Swiper Slider Start -->
                                <div class="swiper-slide">
                                    <!-- Project Item Start -->
                                    <div class="project-item">
                                        <div class="project-item-image">
                                            <a href="project-single.html" data-cursor-text="view">
                                                <figure class="image-anime">
                                                    <img src="{{asset('/Frontend/')}}/images/our-project-image-2.jpg" alt="">
                                                </figure>
                                            </a>
                                        </div>
                                        <div class="project-item-content">
                                            <h2><a href="project-single.html">Modern Luxury Villa</a></h2>
                                            <ul>
                                                <li>Residential Interior</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Project Item End -->
                                </div>
                                <!-- Swiper Slider End -->

                                <!-- Swiper Slider Start -->
                                <div class="swiper-slide">
                                    <!-- Project Item Start -->
                                    <div class="project-item">
                                        <div class="project-item-image">
                                            <a href="project-single.html" data-cursor-text="view">
                                                <figure class="image-anime">
                                                    <img src="{{asset('/Frontend/')}}/images/our-project-image-3.jpg" alt="">
                                                </figure>
                                            </a>
                                        </div>
                                        <div class="project-item-content">
                                            <h2><a href="project-single.html">Boutique Hotel Interiors</a></h2>
                                            <ul>
                                                <li>Hospitality Design</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Project Item End -->
                                </div>
                                <!-- Swiper Slider End -->

                                <!-- Swiper Slider Start -->
                                <div class="swiper-slide">
                                    <!-- Project Item Start -->
                                    <div class="project-item">
                                        <div class="project-item-image">
                                            <a href="project-single.html" data-cursor-text="view">
                                                <figure class="image-anime">
                                                    <img src="{{asset('/Frontend/')}}/images/our-project-image-4.jpg" alt="">
                                                </figure>
                                            </a>
                                        </div>
                                        <div class="project-item-content">
                                            <h2><a href="project-single.html">Corporate Office Space</a></h2>
                                            <ul>
                                                <li>Commercial Interior</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Project Item End -->
                                </div>
                                <!-- Swiper Slider End -->

                                <!-- Swiper Slider Start -->
                                <div class="swiper-slide">
                                    <!-- Project Item Start -->
                                    <div class="project-item">
                                        <div class="project-item-image">
                                            <a href="project-single.html" data-cursor-text="view">
                                                <figure class="image-anime">
                                                    <img src="{{asset('/Frontend/')}}/images/our-project-image-5.jpg" alt="">
                                                </figure>
                                            </a>
                                        </div>
                                        <div class="project-item-content">
                                            <h2><a href="project-single.html">Contemporary Family Home</a></h2>
                                            <ul>
                                                <li>Luxury Interiors</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Project Item End -->
                                </div>
                                <!-- Swiper Slider End -->

                                <!-- Swiper Slider Start -->
                                <div class="swiper-slide">
                                    <!-- Project Item Start -->
                                    <div class="project-item">
                                        <div class="project-item-image">
                                            <a href="project-single.html" data-cursor-text="view">
                                                <figure class="image-anime">
                                                    <img src="{{asset('/Frontend/')}}/images/our-project-image-6.jpg" alt="">
                                                </figure>
                                            </a>
                                        </div>
                                        <div class="project-item-content">
                                            <h2><a href="project-single.html">Scenic Rooftop Garden</a></h2>
                                            <ul>
                                                <li>Residential Interior</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Project Item End -->
                                </div>
                                <!-- Swiper Slider End -->
                            </div>
                        </div>
                    </div>
                    <!-- Project Slider End -->
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Project Company Slider Box Start -->
                    <div class="project-company-slider-box wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Project Company Slider Content Start -->
                        <div class="project-company-slider-content">
                            <h3>Trusted By More Than <span class="counter">100</span>+ Companies</h3>
                        </div>
                        <!-- Hero Company Slider Content End -->

                        <!-- Project Company Slider Start -->
                        <div class="project-company-slider">
                            <div class="swiper">
                                <div class="swiper-wrapper">
                                    <!-- Company Logo Start -->
                                    <div class="swiper-slide">
                                        <div class="company-logo">
                                            <img src="{{asset('/Frontend/')}}/images/company-slider-logo-1.svg" alt="">
                                        </div>
                                    </div>
                                    <!-- Company Logo End -->

                                    <!-- Company Logo Start -->
                                    <div class="swiper-slide">
                                        <div class="company-logo">
                                            <img src="{{asset('/Frontend/')}}/images/company-slider-logo-2.svg" alt="">
                                        </div>
                                    </div>
                                    <!-- Company Logo End -->

                                    <!-- Company Logo Start -->
                                    <div class="swiper-slide">
                                        <div class="company-logo">
                                            <img src="{{asset('/Frontend/')}}/images/company-slider-logo-3.svg" alt="">
                                        </div>
                                    </div>
                                    <!-- Company Logo End -->

                                    <!-- Company Logo Start -->
                                    <div class="swiper-slide">
                                        <div class="company-logo">
                                            <img src="{{asset('/Frontend/')}}/images/company-slider-logo-4.svg" alt="">
                                        </div>
                                    </div>
                                    <!-- Company Logo End -->

                                    <!-- Company Logo Start -->
                                    <div class="swiper-slide">
                                        <div class="company-logo">
                                            <img src="{{asset('/Frontend/')}}/images/company-slider-logo-5.svg" alt="">
                                        </div>
                                    </div>
                                    <!-- Company Logo End -->

                                    <!-- Company Logo Start -->
                                    <div class="swiper-slide">
                                        <div class="company-logo">
                                            <img src="{{asset('/Frontend/')}}/images/company-slider-logo-3.svg" alt="">
                                        </div>
                                    </div>
                                    <!-- Company Logo End -->
                                </div>
                            </div>
                        </div>
                        <!-- Project Company Slider End -->
                    </div>
                    <!-- Project Company Slider Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Projects Section End -->

    <!-- Our Awards Section Start -->
    <div class="our-awards">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our Awards & Certifications</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Industry Recognition That Speaks for Our Work</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                        <p>Explore tailored packages that give you the freedom to choose what works best for your home, lifestyle, and investment without compromising on quality. Explore tailored packages that give you the freedom to choose what works best for your home.</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-6">
                    <!-- Award Image Box Start -->
                    <div class="award-image-box wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Award Image Start -->
                        <div class="award-image">
                            <figure class="image-anime">
                                <img src="{{asset('/Frontend/')}}/images/our-awards-image.jpg" alt="">
                            </figure>
                        </div>
                        <!-- Award Image End -->

                        <!-- Award CTA Box Start -->
                        <div class="award-cta-box">
                            <div class="award-cta-box-content">
                                <h3>Connect With Our Experts to Bring Your Dream Space to Life</h3>
                            </div>
                            <div class="award-cta-box-btn">
                                <a href="contact.html" class="btn-default">Contact Us</a>
                            </div>
                        </div>
                        <!-- Award CTA Box End -->
                    </div>
                    <!-- Award Image Box End -->
                </div>

                <div class="col-xl-6">
                    <!-- Award Item List Start -->
                    <div class="award-item-list">
                        <!-- Award Item Start -->
                        <div class="award-item wow fadeInUp">
                            <div class="award-item-info">
                                <div class="award-item-image">
                                    <figure>
                                        <img src="{{asset('/Frontend/')}}/images/our-award-item-image-1.png" alt="">
                                    </figure>
                                </div>
                                <div class="award-item-cotent">
                                    <ul>
                                        <li>2003</li>
                                    </ul>
                                    <h3>Award for Creative and Functional Interior Solutions</h3>
                                </div>
                            </div>
                            <div class="award-item-btn">
                                <a href="contact.html"><img src="{{asset('/Frontend/')}}/images/arrow-primary.svg" alt=""></a>
                            </div>
                        </div>
                        <!-- Award Item End -->

                        <!-- Award Item Start -->
                        <div class="award-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="award-item-info">
                                <div class="award-item-image">
                                    <figure>
                                        <img src="{{asset('/Frontend/')}}/images/our-award-item-image-2.png" alt="">
                                    </figure>
                                </div>
                                <div class="award-item-cotent">
                                    <ul>
                                        <li>2010</li>
                                    </ul>
                                    <h3>Honour for Pioneering Sustainable and Eco-Friendly Design</h3>
                                </div>
                            </div>
                            <div class="award-item-btn">
                                <a href="contact.html"><img src="{{asset('/Frontend/')}}/images/arrow-primary.svg" alt=""></a>
                            </div>
                        </div>
                        <!-- Award Item End -->

                        <!-- Award Item Start -->
                        <div class="award-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="award-item-info">
                                <div class="award-item-image">
                                    <figure>
                                        <img src="{{asset('/Frontend/')}}/images/our-award-item-image-3.png" alt="">
                                    </figure>
                                </div>
                                <div class="award-item-cotent">
                                    <ul>
                                        <li>2012</li>
                                    </ul>
                                    <h3>Award for Excellence in Innovative Residential Interior Design</h3>
                                </div>
                            </div>
                            <div class="award-item-btn">
                                <a href="contact.html"><img src="{{asset('/Frontend/')}}/images/arrow-primary.svg" alt=""></a>
                            </div>
                        </div>
                        <!-- Award Item End -->

                        <!-- Award Item Start -->
                        <div class="award-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="award-item-info">
                                <div class="award-item-image">
                                    <figure>
                                        <img src="{{asset('/Frontend/')}}/images/our-award-item-image-4.png" alt="">
                                    </figure>
                                </div>
                                <div class="award-item-cotent">
                                    <ul>
                                        <li>2015</li>
                                    </ul>
                                    <h3>Honour for Innovative Approaches to Architecture Design</h3>
                                </div>
                            </div>
                            <div class="award-item-btn">
                                <a href="contact.html"><img src="{{asset('/Frontend/')}}/images/arrow-primary.svg" alt=""></a>
                            </div>
                        </div>
                        <!-- Award Item End -->
                    </div>
                    <!-- Award Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Awards Section End -->

    <!-- Our Pricing Section Start -->
    <div class="our-pricing">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our Pricing Plans</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Simple & Transparent Pricing</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We believe in honest pricing with no hidden costs. Our clear packages are designed to offer complete transparency and value at every stage of your project.</p>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <!-- Pricing Item Start -->
                    <div class="pricing-item wow fadeInUp">
                        <div class="pricing-item-header">
                            <div class="icon-box">
                                <img src="{{asset('/Frontend/')}}/images/icon-pricing-1.svg" alt="">
                            </div>
                            <div class="pricing-item-title">
                                <h3>Basic Package</h3>
                                <p>Per Month</p>
                            </div>
                            <div class="pricing-item-content">
                                <p>This package provides foundational design support to elevate your space effortlessly.</p>
                            </div>
                        </div>
                        <div class="pricing-item-body">
                            <div class="pricing-item-list">
                                <h3>What's Included:</h3>
                                <ul>
                                    <li>Premium 3D visuals & moodboards</li>
                                    <li>Material sourcing & vendor manages</li>
                                </ul>
                            </div>
                            <div class="pricing-item-price">
                                <h2>$1999.00 <sub>/Monthly</sub></h2>
                            </div>
                            <div class="pricing-item-btn">
                                <a href="contact.html" class="btn-default">Get Started With Plan</a>
                            </div>
                        </div>
                    </div>
                    <!-- Pricing Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Pricing Item Start -->
                    <div class="pricing-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="pricing-item-header">
                            <div class="icon-box">
                                <img src="{{asset('/Frontend/')}}/images/icon-pricing-2.svg" alt="">
                            </div>
                            <div class="pricing-item-title">
                                <h3>Standard Package</h3>
                                <p>Per Month</p>
                            </div>
                            <div class="pricing-item-content">
                                <p>This package provides foundational design support to elevate your space effortlessly.</p>
                            </div>
                        </div>
                        <div class="pricing-item-body">
                            <div class="pricing-item-list">
                                <h3>What's Included:</h3>
                                <ul>
                                    <li>Premium 3D visuals & moodboards</li>
                                    <li>Material sourcing & vendor manages</li>
                                </ul>
                            </div>
                            <div class="pricing-item-price">
                                <h2>$2999.00 <sub>/Monthly</sub></h2>
                            </div>
                            <div class="pricing-item-btn">
                                <a href="contact.html" class="btn-default">Get Started With Plan</a>
                            </div>
                        </div>
                    </div>
                    <!-- Pricing Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Pricing Item Start -->
                    <div class="pricing-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="pricing-item-header">
                            <div class="icon-box">
                                <img src="{{asset('/Frontend/')}}/images/icon-pricing-3.svg" alt="">
                            </div>
                            <div class="pricing-item-title">
                                <h3>Premium Package</h3>
                                <p>Per Month</p>
                            </div>
                            <div class="pricing-item-content">
                                <p>This package provides foundational design support to elevate your space effortlessly.</p>
                            </div>
                        </div>
                        <div class="pricing-item-body">
                            <div class="pricing-item-list">
                                <h3>What's Included:</h3>
                                <ul>
                                    <li>Premium 3D visuals & moodboards</li>
                                    <li>Material sourcing & vendor manages</li>
                                </ul>
                            </div>
                            <div class="pricing-item-price">
                                <h2>$10999.00 <sub>/Monthly</sub></h2>
                            </div>
                            <div class="pricing-item-btn">
                                <a href="contact.html" class="btn-default">Get Started With Plan</a>
                            </div>
                        </div>
                    </div>
                    <!-- Pricing Item End -->
                </div>

                <div class="col-lg-12">
                    <!-- Pricing Benifit List Start -->
                    <div class="pricing-benefit-list wow fadeInUp" data-wow-delay="0.6s">
                        <ul>
                            <li><img src="{{asset('/Frontend/')}}/images/icon-pricing-benefit-1.svg" alt="">Get 30 day free trial</li>
                            <li><img src="{{asset('/Frontend/')}}/images/icon-pricing-benefit-2.svg" alt="">No any hidden fee pay</li>
                            <li><img src="{{asset('/Frontend/')}}/images/icon-pricing-benefit-3.svg" alt="">You can cancel anytime </li>
                        </ul>
                    </div>
                    <!-- Pricing Benifit List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Pricing Section End -->

    <!-- Our Testimonials Section Start -->
    <div class="our-testimonials">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our Testimonials</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Voices of Appreciation from Our Happy Clients</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <!-- Testimonial Image Box Start -->
                    <div class="testimonial-image-box wow fadeInUp">
                        <!-- Testimonial Image Start -->
                        <div class="testimonial-image">
                            <figure class="image-anime">
                                <img src="{{asset('/Frontend/')}}/images/our-testimonial-image.jpg" alt="">
                            </figure>
                        </div>
                        <!-- Testimonial Image End -->

                        <!-- Testimonial Client Box Start -->
                        <div class="testimonial-client-box">
                            <!-- Satisfy Client Images Start -->
                            <div class="satisfy-client-images">
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="{{asset('/Frontend/')}}/images/author-1.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="{{asset('/Frontend/')}}/images/author-2.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="{{asset('/Frontend/')}}/images/author-3.jpg" alt="">
                                    </figure>
                                </div>

                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="{{asset('/Frontend/')}}/images/author-4.jpg" alt="">
                                    </figure>
                                </div>

                                <div class="satisfy-client-image add-more">
                                    <h3><span class="counter">15</span>+</h3>
                                </div>
                            </div>
                            <!-- Satisfy Client Images End -->

                            <div class="testimonial-client-box-content">
                                <h3>Satisfied Customers Across Regions</h3>
                            </div>
                        </div>
                        <!-- Testimonial Client Box End -->
                    </div>
                    <!-- Testimonial Image Box End -->
                </div>

                <div class="col-xl-8 col-md-6">
                    <!-- Testimonial Slider Start -->
                    <div class="testimonial-slider wow fadeInUp" data-wow-delay="0.2s">
                        <div class="swiper">
                            <div class="swiper-wrapper" data-cursor-text="Drag">
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <!-- Testimonial Item Start -->
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-header">
                                            <div class="testimonial-item-logo">
                                                <img src="{{asset('/Frontend/')}}/images/testimonial-company-logo-1.svg" alt="">
                                            </div>
                                            <div class="testimonial-item-quote">
                                                <img src="{{asset('/Frontend/')}}/images/testimonial-item-quote.svg" alt="">
                                            </div>
                                        </div>
                                        <div class="testimonial-item-body">
                                            <div class="testimonial-item-content">
                                                <p>“ Working with this team was one of the best decisions we made during home renovation. They took time to truly understand our lifestyle & the challenges we faced with space “</p>
                                            </div>
                                            <div class="testimonial-author-content">
                                                <h3>Brooklyn Simmons</h3>
                                                <p>Homeowner</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Item End -->
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <!-- Testimonial Item Start -->
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-header">
                                            <div class="testimonial-item-logo">
                                                <img src="{{asset('/Frontend/')}}/images/testimonial-company-logo-2.svg" alt="">
                                            </div>
                                            <div class="testimonial-item-quote">
                                                <img src="{{asset('/Frontend/')}}/images/testimonial-item-quote.svg" alt="">
                                            </div>
                                        </div>
                                        <div class="testimonial-item-body">
                                            <div class="testimonial-item-content">
                                                <p>“ Their team redesigned our office space with creativity and precision. The result is a functional, modern environment that has improved both productivity and aesthetics. ”</p>
                                            </div>
                                            <div class="testimonial-author-content">
                                                <h3>Leslie Alexander</h3>
                                                <p>Business Owner</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Item End -->
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <!-- Testimonial Item Start -->
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-header">
                                            <div class="testimonial-item-logo">
                                                <img src="{{asset('/Frontend/')}}/images/testimonial-company-logo-3.svg" alt="">
                                            </div>
                                            <div class="testimonial-item-quote">
                                                <img src="{{asset('/Frontend/')}}/images/testimonial-item-quote.svg" alt="">
                                            </div>
                                        </div>
                                        <div class="testimonial-item-body">
                                            <div class="testimonial-item-content">
                                                <p>“ Our stay was magical! Waking up to the sounds nature while enjoying comfort of bed was the best of worlds. The team made everything seamless, from check-in to organizing.”</p>
                                            </div>
                                            <div class="testimonial-author-content">
                                                <h3>Kristin Watson</h3>
                                                <p>Homeowner</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Item End -->
                                </div>
                                <!-- Testimonial Slide End -->
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial Slider End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{asset('/Frontend/')}}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <i><img src="{{asset('/Frontend/')}}/images/icon-phone-white.svg" alt=""></i>
                            </div>
                        </div>
                        <!-- Satisfy Client Images End -->
                        <p>Experience design where vision and precision come together beautifully - <a href="contact.html">Contact Us Today</a></p>
                        <ul>
                            <li><span class="counter">4.9</span>/5</li>
                            <li>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </li>
                            <li>Over 4200 Reviews</li>
                        </ul>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Testimonials Section End -->

    <!-- Our Faqs Section Start -->
    <div class="our-faqs">
        <div class="container">
            <div class="row">
                <div class="col-xl-5">
                    <!-- Faqs Content Start -->
                    <div class="faqs-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Frequently Asked Questions</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Your Design Questions Clearly Explained</h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Us Circle Start -->
                        <div class="contact-us-circle wow fadeInUp" data-wow-delay="0.2s">
                            <a href="contact.html">
                                <img src="{{asset('/Frontend/')}}/images/contact-us-circle.svg" alt="">
                            </a>
                        </div>
                        <!-- Contact Us Circle End -->
                    </div>
                    <!-- Faqs Content End -->
                </div>

                <div class="col-xl-7">
                    <!-- FAQ Accordion Start -->
                    <div class="faq-accordion" id="faqaccordion">
                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                    Q1. Can you work with my existing furniture or layout?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" role="region" aria-labelledby="heading1" data-bs-parent="#faqaccordion">
                                <div class="accordion-body">
                                    <p>Absolutely. We can incorporate your existing furniture, décor, and layout preferences into the new design to maintain continuity and budget efficiency.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                    Q2. What is the estimated cost for a design project?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" role="region" aria-labelledby="heading2" data-bs-parent="#faqaccordion">
                                <div class="accordion-body">
                                    <p>Absolutely. We can incorporate your existing furniture, décor, and layout preferences into the new design to maintain continuity and budget efficiency.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    Q3. Do you offer both residential and commercial design services?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" role="region" aria-labelledby="heading3" data-bs-parent="#faqaccordion">
                                <div class="accordion-body">
                                    <p>Absolutely. We can incorporate your existing furniture, décor, and layout preferences into the new design to maintain continuity and budget efficiency.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                            <h2 class="accordion-header" id="heading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                    Q4. Will I be involved in selecting materials and finishes?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" role="region" aria-labelledby="heading4" data-bs-parent="#faqaccordion">
                                <div class="accordion-body">
                                    <p>Absolutely. We can incorporate your existing furniture, décor, and layout preferences into the new design to maintain continuity and budget efficiency.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                            <h2 class="accordion-header" id="heading5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                    Q5. Can you handle end-to-end execution along with design?
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" role="region" aria-labelledby="heading5" data-bs-parent="#faqaccordion">
                                <div class="accordion-body">
                                    <p>Absolutely. We can incorporate your existing furniture, décor, and layout preferences into the new design to maintain continuity and budget efficiency.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->
                    </div>
                    <!-- FAQ Accordion End -->
                </div>

                <div class="col-lg-12">
                    <!-- Faqs Counter List Start -->
                    <div class="faqs-counter-list wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Faqs Counter Item Start -->
                        <div class="faqs-counter-item">
                            <h2><span class="counter">55</span>+</h2>
                            <p>Expert Team Members</p>
                        </div>
                        <!-- Faqs Counter Item End -->

                        <!-- Faqs Counter Item Start -->
                        <div class="faqs-counter-item">
                            <h2><span class="counter">250</span>+</h2>
                            <p>Completed Projects</p>
                        </div>
                        <!-- Faqs Counter Item End -->

                        <!-- Faqs Counter Item Start -->
                        <div class="faqs-counter-item">
                            <h2><span class="counter">300</span>+</h2>
                            <p>3D Renderings Delivered</p>
                        </div>
                        <!-- Faqs Counter Item End -->

                        <!-- Faqs Counter Item Start -->
                        <div class="faqs-counter-item">
                            <h2><span class="counter">98</span>%</h2>
                            <p>Client Satisfaction Rate</p>
                        </div>
                        <!-- Faqs Counter Item End -->

                        <!-- Faqs Counter Item Start -->
                        <div class="faqs-counter-item">
                            <h2><span class="counter">250</span>+</h2>
                            <p>Vendor & Material Partners</p>
                        </div>
                        <!-- Faqs Counter Item End -->
                    </div>
                    <!-- Faqs Counter List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Faqs Section End -->

    <!-- Our Blog Section Start -->
    <div class="our-blog">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Latest Blogs</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Explore the Latest Trends and Expert Insights</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>Dive into curated articles and guides that help you understand design possibilities and make informed choices for your spaces.</p>
                        </div>
                        <!-- Section Title Content End -->

                        <!-- Section Button Start -->
                        <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="blog.html" class="btn-default">View All Blogs</a>
                        </div>
                        <!-- Section Button End -->
                    </div>
                    <!-- Section Content Button End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp">
                        <!-- Post Featured Image Start-->
                        <div class="post-featured-image">
                            <a href="blog-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{asset('/Frontend/')}}/images/post-1.jpg" alt="">
                                </figure>
                            </a>
                            <div class="post-item-tags">
                                <a href="blog-single.html">Interior Design</a>
                            </div>
                        </div>
                        <!-- Post Featured Image End -->

                        <!-- Post Item Body Start -->
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="blog-single.html">How to Choose the Perfect Furniture for Every Room</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="blog-single.html" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                        <!-- Post Item Body End -->
                    </div>
                    <!-- Post Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Post Featured Image Start-->
                        <div class="post-featured-image">
                            <a href="blog-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{asset('/Frontend/')}}/images/post-2.jpg" alt="">
                                </figure>
                            </a>
                            <div class="post-item-tags">
                                <a href="blog-single.html">Interior Materials</a>
                            </div>
                        </div>
                        <!-- Post Featured Image End -->

                        <!-- Post Item Body Start -->
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="blog-single.html">A Complete Guide to Interior Design Styles Explained</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="blog-single.html" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                        <!-- Post Item Body End -->
                    </div>
                    <!-- Post Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Post Featured Image Start-->
                        <div class="post-featured-image">
                            <a href="blog-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{asset('/Frontend/')}}/images/post-3.jpg" alt="">
                                </figure>
                            </a>
                            <div class="post-item-tags">
                                <a href="blog-single.html">Architectural Innovation</a>
                            </div>
                        </div>
                        <!-- Post Featured Image End -->

                        <!-- Post Item Body Start -->
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="blog-single.html">How to Create a Cohesive Interior Design Color Palette</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="blog-single.html" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                        <!-- Post Item Body End -->
                    </div>
                    <!-- Post Item End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Blog Section End -->
@endsection



{{--@php
    $sliderCount = $sliders->count();
@endphp

<div class="hero-slider owl-carousel owl-theme" data-slider-count="{{ $sliders->count() }}">
    @foreach($sliders as $slider)
        <div class="hero dark-section">
            <img
                src="{{ asset($slider->image) }}"
                alt="{{ $slider->heading_one }}"
                class="hero-bg-img"
                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                decoding="async"
            >
            <div class="hero-overlay"></div>

            <div class="container hero-inner">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="hero-content">
                            <div class="section-title">
                                <h3>{{ $slider->heading_top }}</h3>
                                <h1 data-cursor="-opaque">{{ $slider->heading_one }}</h1>
                                <div>{!! $slider->description !!}</div>
                            </div>

                            <div class="hero-body">
                                <div class="hero-btn">
                                    <a href="{{ $slider->button_one_url ?: '#' }}" class="btn-default">
                                        {{ $slider->button_one ?? 'Get Free Quote' }}
                                    </a>
                                </div>
                                <div class="video-play-button">
                                    <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">
                                        <i class="fa-solid fa-play"></i>
                                    </a>
                                    <p>Watch Our Video</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<style>
    .hero-slider,
    .hero-slider .owl-stage-outer,
    .hero-slider .owl-stage,
    .hero-slider .owl-item {
        height: 100vh; /* প্রয়োজনমতো desktop height */
    }

    .hero-slider .hero {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        /*display: flex;*/
        align-items: center;
    }

    .hero-slider .hero-bg-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: 0;
    }

    .hero-slider .hero-overlay {
        position: absolute;
        inset: 0;
        /*background: rgba(91, 89, 89, 0.45); !* dark-section contrast *!*/
        z-index: 1;
    }

    .hero-slider .hero-inner {
        position: relative;
        z-index: 2;
    }

    @media (max-width: 991px) {
        .hero-slider,
        .hero-slider .owl-stage-outer,
        .hero-slider .owl-stage,
        .hero-slider .owl-item {
            height: 400px;
        }
    }
</style>
@push('js')
    <script>
        (function () {
            var attempts = 0;

            function initHeroSlider() {
                var $hero = window.jQuery && window.jQuery('.hero-slider');

                if (!$hero || !$hero.length || typeof window.jQuery.fn.owlCarousel !== 'function') {
                    if (++attempts < 40) {
                        setTimeout(initHeroSlider, 50);
                    }
                    return;
                }

                $hero.each(function () {
                    var $el = window.jQuery(this);
                    if ($el.hasClass('owl-loaded') || $el.data('owl-init-done')) return;
                    $el.data('owl-init-done', true);

                    var count = parseInt($el.attr('data-slider-count'), 10) || $el.children('.hero').length;

                    $el.owlCarousel({
                        items: 1,
                        loop: count > 1,
                        margin: 0,
                        nav: false,
                        dots: count > 1,
                        // autoplay: count > 1,
                        // autoplayTimeout: 5000,
                        autoplaySpeed: 800,
                        smartSpeed: 800,
                        autoplayHoverPause: false,
                        mouseDrag: count > 1,
                        touchDrag: count > 1
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initHeroSlider);
            } else {
                initHeroSlider();
            }
        })();
    </script>
@endpush--}}
