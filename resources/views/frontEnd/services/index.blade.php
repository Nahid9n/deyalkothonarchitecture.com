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
                        <h3 class="wow fadeInUp">{{ $page['features_label'] }}</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['features_title'] }}</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-5">
                    <!-- Feature Counter List Start -->
                    <div class="feature-counter-list wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Feature Counter Item Start -->
                        <div class="feature-counter-item">
                            <h2><span class="counter">{{ $page['counter_1_number'] }}</span>+</h2>
                            <h3>{{ $page['counter_1_text'] }}</h3>
                        </div>
                        <!-- Feature Counter Item End -->

                        <!-- Feature Counter Item Start -->
                        <div class="feature-counter-item">
                            <h2><span class="counter">{{ $page['counter_2_number'] }}</span>+</h2>
                            <h3>{{ $page['counter_2_text'] }}</h3>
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
                                <img src="{{ asset($page['image']) }}" alt="">
                            </figure>
                        </div>
                        <!-- Feature Image End -->

                        <!-- Watch Our Video Circle Start -->
                        <div class="watch-our-video-circle">
                            <a href="{{ $page['video_url'] }}" class="popup-video" data-cursor-text="Play">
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
                                    <h3>{{ $page['feature_1_title'] }}</h3>
                                    <p>{{ $page['feature_1_text'] }}</p>
                                </div>
                            </div>
                            <!-- Feature Item Header End -->

                            <!-- Feature Item Body Start -->
                            <div class="feature-item-body">
                                <ul>@foreach(\App\Models\ServicePageSetting::lines($page['feature_1_points']) as $line)<li>{{ $line }}</li>@endforeach</ul>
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
                                    <h3>{{ $page['feature_2_title'] }}</h3>
                                    <p>{{ $page['feature_2_text'] }}</p>
                                </div>
                            </div>
                            <!-- Feature Item Header End -->

                            <!-- Feature Item Body Start -->
                            <div class="feature-item-body">
                                <ul>@foreach(\App\Models\ServicePageSetting::lines($page['feature_2_points']) as $line)<li>{{ $line }}</li>@endforeach</ul>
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
                            <ul>@foreach(\App\Models\ServicePageSetting::lines($page['footer_list']) as $line)<li>{{ $line }}</li>@endforeach</ul>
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
                            <p>{{ $page['footer_text'] }} <a href="{{ route('contact') }}">Get Free Quote</a></p>
                        </div>
                        <!-- Section Footer Text End -->
                    </div>
                    <!-- Our Feature Footer End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Features Section End -->

    <!-- {{ $page['works_label'] }} Section Start-->
    <div class="how-it-works">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">How It Works</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $page['works_title'] }}</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-xl-6">
                    <!-- Section Content Button Start -->
                    <div class="section-content-btn">
                        <!-- Section Title Content Start -->
                        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                            <p>{{ $page['works_text'] }}</p>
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
                                <h3>{{ $page['step_1_title'] }}</h3>
                                <p>{{ $page['step_1_text'] }}</p>
                                <ul>@foreach(\App\Models\ServicePageSetting::lines($page['step_1_points']) as $line)<li>{{ $line }}</li>@endforeach</ul>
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
                                <h3>{{ $page['step_2_title'] }}</h3>
                                <p>{{ $page['step_2_text'] }}</p>
                                <ul>@foreach(\App\Models\ServicePageSetting::lines($page['step_2_points']) as $line)<li>{{ $line }}</li>@endforeach</ul>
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
                                <h3>{{ $page['step_3_title'] }}</h3>
                                <p>{{ $page['step_3_text'] }}</p>
                                <ul>@foreach(\App\Models\ServicePageSetting::lines($page['step_3_points']) as $line)<li>{{ $line }}</li>@endforeach</ul>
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
                                <h3>{{ $page['step_4_title'] }}</h3>
                                <p>{{ $page['step_4_text'] }}</p>
                                <ul>@foreach(\App\Models\ServicePageSetting::lines($page['step_4_points']) as $line)<li>{{ $line }}</li>@endforeach</ul>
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
                        <p>{{ $page['footer_text'] }} <a href="{{ route('contact') }}">Get Free Quote</a></p>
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
