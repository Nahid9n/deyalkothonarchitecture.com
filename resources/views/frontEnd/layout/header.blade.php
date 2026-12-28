<!-- Topbar Section Start -->
<div class="topbar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-6">
                <div class="topbar-contact-info"><ul>
@if($web_setting?->phone)<li><img src="{{ asset('Frontend/images/icon-phone-white.svg') }}" alt=""> <a href="tel:{{ preg_replace('/[^0-9+]/','',$web_setting->phone) }}">{{ $web_setting->phone }}</a></li>@endif
@if($web_setting?->email)<li><img src="{{ asset('Frontend/images/icon-mail-white.svg') }}" alt=""> <a href="mailto:{{ $web_setting->email }}">{{ $web_setting->email }}</a></li>@endif
@if($web_setting?->header_top_text)<li>{{ $web_setting->header_top_text }}</li>@endif
</ul></div></div>
<div class="col-lg-5 col-md-6"><div class="topbar-social-links"><ul>
@foreach(['facebook'=>'facebook-f','linkedin'=>'linkedin-in','youtube'=>'youtube','twitter'=>'x-twitter'] as $key=>$icon)
@if($web_setting?->$key)<li><a href="{{ $web_setting->$key }}" target="_blank" rel="noopener"><i class="fa-brands fa-{{ $icon }}"></i>{{ ucfirst($key) }}</a></li>@endif
@endforeach
</ul></div></div></div></div></div>
<!-- Topbar Section End -->
@php
    $services = \App\Models\Service::where('status',1)->whereNull('parent_id')->latest()->get();
@endphp
<!-- Header Start -->
<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg" style="background-color: black; padding: 0px">
            <div class="container">
                <!-- Logo Start -->
                <a class="navbar-brand" href="{{route('home')}}">
                    <img style="width: 220px" src="{{ asset($web_setting->header_logo) }}" alt="Logo">
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('home')}}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('about')}}">About Us</a>
                            </li>
                            <li class="nav-item submenu"><a class="nav-link" href="#">Services</a>
                                <ul>
                                    @foreach($services as $service)
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('service.details',$service->slug) }}">{{$service->name}}</a>
                                    </li>
                                    @endforeach
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('services') }}">All Services</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="{{route('project.gallery')}}">Project Gallery</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{route('clients')}}">Clients</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{route('articles')}}">Articles</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{route('team')}}">Teams</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{route('contact')}}">Contact Us</a></li>
                        </ul>
                    </div>

                    <!-- Header Btn Start -->
                    <div class="header-btn">
                        <a href="{{ route('contact') }}" class="btn-default">Contact Us</a>
                    </div>
                    <!-- Header Btn End -->
                </div>
                <!-- Main Menu End -->
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<!-- Header End -->
