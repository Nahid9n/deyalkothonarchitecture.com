@extends('frontEnd.layout.app')

@section('title', 'Home Page')

@section('body')
    @php($works = \App\Models\ServicePageSetting::content())
    @if($slider)
    <!-- Hero Section Start -->
    <div class="hero dark-section parallaxie" style="background-image: url('{{ asset($slider->image) }}');">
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
    @endif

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
                                    <img loading="lazy" src="{{ asset($page['about_image_1']) }}" alt="">
                                </figure>
                            </div>
                            <!-- About Us Image 1 End -->
                        </div>
                        <!-- About Us Image Box 1 End -->

                        <!-- About Us Image Box 2 Start -->
                        <div class="about-us-image-box-2">
                            <!-- About Us Image Title Start -->
                            <div class="about-us-image-title">
                                <h2>{{ $page['about_brand'] }}</h2>
                            </div>
                            <!-- About Us Image Title End -->

                            <!-- About Us Image 2 Start -->
                            <div class="about-us-image">
                                <figure class="image-anime">
                                    <img loading="lazy" src="{{ asset($page['about_image_2']) }}" alt="">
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
                            <h3 class="wow fadeInUp">{{ $page['about_label'] }}</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['about_title'] }}</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $page['about_text'] }}</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Body Start -->
                        <div class="about-us-body">
                            <!-- About Us List Start -->
                            <div class="about-us-list wow fadeInUp" data-wow-delay="0.4s">
                                <ul>
                                    @foreach(\App\Models\ServicePageSetting::lines($page['about_points']) as $line)<li>{{ $line }}</li>@endforeach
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
                                            <img loading="lazy" src="{{asset('/Frontend/')}}/images/icon-about-item-1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="about-us-item-content">
                                        <p>{{ $aboutSetting?->mission_text }}</p>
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
                                            <img loading="lazy" src="{{asset('/Frontend/')}}/images/icon-about-item-2.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="about-us-item-content">
                                        <p>{{ $aboutSetting?->vision_text }}</p>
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
                                <a href="{{ route('about') }}" class="btn-default">More About Us</a>
                            </div>
                            <!-- About Us Button End -->

                            <!-- Section Footer Text Start -->
                            <div class="section-footer-text section-satisfy-img">
                                <!-- Satisfy Client Images Start -->
                                <div class="satisfy-client-images">
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img loading="lazy" src="{{asset('/Frontend/')}}/images/author-1.jpg" alt="">
                                        </figure>
                                    </div>
                                    <div class="satisfy-client-image add-more">
                                        <img loading="lazy" src="{{asset('/Frontend/')}}/images/icon-phone-white.svg" alt="">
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

    <!-- Our Services Section Start -->
    <div class="our-services">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">{{ $page['services_label'] }}</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['services_title'] }}</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>{{ $page['services_text'] }}</p>
                        </div>
                        <!-- Section Title Content End -->

                        <!-- Section Button Start -->
                        <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="{{ route('services') }}" class="btn-default">View All Services</a>
                        </div>
                        <!-- Section Button End -->
                    </div>
                    <!-- Section Content Button End -->
                </div>
            </div>

            <div class="row service-item-list">
                @foreach($services->take(4) as $service)
                    <div class="col-xl-3 col-md-6">
                        @include('frontEnd.component.serviceCard', ['service' => $service])
                    </div>
                @endforeach

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text wow fadeInUp" data-wow-delay="0.4s">
                        <p><span>Free</span>Discover Our Tailored Architecture & Interior Services - <a href="{{ route('contact') }}">Where Style Meets Structure</a></p>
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
                            <h3 class="wow fadeInUp">{{ $page['why_label'] }}</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['why_title'] }}</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $page['why_text'] }}</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Why Choose Items List Start -->
                        <div class="why-choose-items-list wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Why Choose Item Start -->
                            <div class="why-choose-item">
                                <div class="icon-box">
                                    <img loading="lazy" src="{{asset('/Frontend/')}}/images/icon-why-choose-us-item.svg" alt="">
                                </div>
                                <div class="why-choose-item-content">
                                    <h3>{{ $page['why_item_title'] }}</h3>
                                    <p>{{ $page['why_item_text'] }}</p>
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
                                <div class="skillbar" data-percent="{{ $page['skill_1_percent'] }}%">
                                    <div class="skill-data">
                                        <div class="skill-title">{{ $page['skill_1_title'] }}</div>
                                        <div class="skill-no">{{ $page['skill_1_percent'] }}%</div>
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
                                <div class="skillbar" data-percent="{{ $page['skill_2_percent'] }}%">
                                    <div class="skill-data">
                                        <div class="skill-title">{{ $page['skill_2_title'] }}</div>
                                        <div class="skill-no">{{ $page['skill_2_percent'] }}%</div>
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
                                    <img loading="lazy" src="{{asset('/Frontend/')}}/images/contact-us-circle.svg" alt="">
                                </a>
                            </div>
                            <!-- Contact Us Circle End -->

                            <!-- Why Choose Image 1 Start -->
                            <div class="why-choose-image">
                                <figure class="image-anime">
                                    <img loading="lazy" src="{{ asset($page['why_image_1']) }}" alt="">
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
                                    <img loading="lazy" src="{{ asset($page['why_image_2']) }}" alt="">
                                </figure>
                            </div>
                            <!-- Why Choose Image 2 End -->

                            <!-- Why Choose Counter Box Start -->
                            <div class="why-choose-counter-box">
                                <h2><span class="counter">{{ $page['why_counter'] }}</span>+</h2>
                                <h3>{{ $page['why_counter_text'] }}</h3>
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
                                    <img loading="lazy" src="{{asset('/Frontend/')}}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img loading="lazy" src="{{asset('/Frontend/')}}/images/icon-phone-white.svg" alt="">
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
                                <img loading="lazy" src="{{ asset($page['video_image']) }}" alt="">
                            </figure>
                        </div>
                        <!-- Intro Image End -->

                        <!-- Video Play Button Start -->
                        <div class="video-play-button">
                            <a href="{{ $page['video_url'] }}" class="popup-video" data-cursor-text="Play">Play</a>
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
                        <h3 class="wow fadeInUp">{{ $works['works_label'] }}</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $works['works_title'] }}</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>{{ $works['works_text'] }}</p>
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
                @foreach(range(1, 4) as $n)
                    <div class="col-xl-3 col-md-6">
                        <div class="how-works-item wow fadeInUp" data-wow-delay="{{ ($n - 1) * 0.2 }}s">
                            <div class="icon-box">
                                <img loading="lazy" src="{{ asset('Frontend/images/icon-how-works-item-'.$n.'.svg') }}" alt="">
                            </div>
                            <div class="how-works-item-body">
                                <div class="how-works-item-content">
                                    <h3>{{ $works['step_'.$n.'_title'] }}</h3>
                                    <p>{{ $works['step_'.$n.'_text'] }}</p>
                                    <ul>
                                        @foreach(\App\Models\ServicePageSetting::lines($works['step_'.$n.'_points']) as $line)<li>{{ $line }}</li>@endforeach
                                    </ul>
                                </div>
                                <div class="how-works-item-no"><h2>0{{ $n }}</h2></div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img loading="lazy" src="{{asset('/Frontend/')}}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img loading="lazy" src="{{asset('/Frontend/')}}/images/icon-phone-white.svg" alt="">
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

    <!-- Our Projects Section Start -->
    <div class="our-projects dark-section">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">{{ $page['projects_label'] }}</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['projects_title'] }}</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>{{ $page['projects_text'] }}</p>
                        </div>
                        <!-- Section Title Content End -->

                        <!-- Section Button Start -->
                        <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="{{ route('clients') }}" class="btn-default">View All Projects</a>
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
                                @foreach($projects as $project)
                                    <div class="swiper-slide">
                                        <div class="project-item">
                                            <div class="project-item-image">
                                                <a href="{{ route('clients.details', $project->slug) }}" data-cursor-text="view">
                                                    <figure class="image-anime">
                                                        <img loading="lazy" src="{{ asset($project->image) }}" alt="{{ $project->title }}" loading="lazy">
                                                    </figure>
                                                </a>
                                            </div>
                                            <div class="project-item-content">
                                                <h2><a href="{{ route('clients.details', $project->slug) }}">{{ $project->title }}</a></h2>
                                                <ul><li>{{ $project->category }}</li></ul>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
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
                            <h3>Trusted By More Than <span class="counter">{{ $page['company_count'] }}</span>+ Companies</h3>
                        </div>
                        <!-- Hero Company Slider Content End -->

                        <!-- Project Company Slider Start -->
                        <div class="project-company-slider">
                            <div class="swiper">
                                <div class="swiper-wrapper">
                                    @foreach(range(1, 5) as $n)
                                        <div class="swiper-slide">
                                            <div class="company-logo"><img src="{{ asset($page['company_logo_'.$n]) }}" alt="" loading="lazy"></div>
                                        </div>
                                    @endforeach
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
                        <h3 class="wow fadeInUp">{{ $page['awards_label'] }}</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['awards_title'] }}</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                        <p>{{ $page['awards_text'] }}</p>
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
                                <img loading="lazy" src="{{ asset($page['awards_image']) }}" alt="">
                            </figure>
                        </div>
                        <!-- Award Image End -->

                        <!-- Award CTA Box Start -->
                        <div class="award-cta-box">
                            <div class="award-cta-box-content">
                                <h3>{{ $page['awards_cta'] }}</h3>
                            </div>
                            <div class="award-cta-box-btn">
                                <a href="{{ route('contact') }}" class="btn-default">Contact Us</a>
                            </div>
                        </div>
                        <!-- Award CTA Box End -->
                    </div>
                    <!-- Award Image Box End -->
                </div>

                <div class="col-xl-6">
                    <!-- Award Item List Start -->
                    <div class="award-item-list">
                        @foreach(range(1, 4) as $n)
                            <div class="award-item wow fadeInUp" data-wow-delay="{{ ($n - 1) * 0.2 }}s">
                                <div class="award-item-info">
                                    <div class="award-item-image">
                                        <figure><img src="{{ asset($page['award_'.$n.'_image']) }}" alt="" loading="lazy"></figure>
                                    </div>
                                    <div class="award-item-cotent">
                                        <ul><li>{{ $page['award_'.$n.'_year'] }}</li></ul>
                                        <h3>{{ $page['award_'.$n.'_title'] }}</h3>
                                    </div>
                                </div>
                                <div class="award-item-btn">
                                    <a href="{{ route('contact') }}"><img loading="lazy" src="{{ asset('Frontend/images/arrow-primary.svg') }}" alt=""></a>
                                </div>
                            </div>
                        @endforeach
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
                        <h3 class="wow fadeInUp">{{ $page['pricing_label'] }}</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['pricing_title'] }}</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $page['pricing_text'] }}</p>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                @foreach(range(1, 3) as $n)
                    <div class="col-xl-4 col-md-6">
                        <div class="pricing-item wow fadeInUp" data-wow-delay="{{ ($n - 1) * 0.2 }}s">
                            <div class="pricing-item-header">
                                <div class="icon-box"><img loading="lazy" src="{{ asset('Frontend/images/icon-pricing-'.$n.'.svg') }}" alt=""></div>
                                <div class="pricing-item-title">
                                    <h3>{{ $page['plan_'.$n.'_name'] }}</h3>
                                    <p>Per Month</p>
                                </div>
                                <div class="pricing-item-content"><p>{{ $page['plan_'.$n.'_text'] }}</p></div>
                            </div>
                            <div class="pricing-item-body">
                                <div class="pricing-item-list">
                                    <h3>What's Included:</h3>
                                    <ul>
                                        @foreach(\App\Models\ServicePageSetting::lines($page['plan_'.$n.'_points']) as $line)<li>{{ $line }}</li>@endforeach
                                    </ul>
                                </div>
                                <div class="pricing-item-price"><h2>{{ $page['plan_'.$n.'_price'] }} <sub>/Monthly</sub></h2></div>
                                <div class="pricing-item-btn"><a href="{{ route('request-quote') }}" class="btn-default">Get Started With Plan</a></div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-lg-12">
                    <!-- Pricing Benifit List Start -->
                    <div class="pricing-benefit-list wow fadeInUp" data-wow-delay="0.6s">
                        <ul>
                            @foreach(\App\Models\ServicePageSetting::lines($page['pricing_benefits']) as $line)
                                <li><img loading="lazy" src="{{ asset('Frontend/images/icon-pricing-benefit-'.($loop->index % 3 + 1).'.svg') }}" alt="">{{ $line }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <!-- Pricing Benifit List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Pricing Section End -->

    @if($testimonials->isNotEmpty())
        @include('frontEnd.component.testimonialsSection')
    @endif

    @if($faqs->isNotEmpty())
        @include('frontEnd.component.faqsSection')
    @endif

    <!-- Our Blog Section Start -->
    <div class="our-blog">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">{{ $page['blog_label'] }}</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['blog_title'] }}</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>{{ $page['blog_text'] }}</p>
                        </div>
                        <!-- Section Title Content End -->

                        <!-- Section Button Start -->
                        <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="{{ route('articles') }}" class="btn-default">View All Blogs</a>
                        </div>
                        <!-- Section Button End -->
                    </div>
                    <!-- Section Content Button End -->
                </div>
            </div>

            <div class="row">
                @foreach($articles as $article)
                    <div class="col-xl-4 col-md-6">
                        @include('frontEnd.component.articleCard', ['article' => $article])
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Our Blog Section End -->
@endsection
