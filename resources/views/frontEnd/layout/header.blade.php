<!-- Topbar Section Start -->
<div class="topbar">
    <div class="container">
        <div class="row align-items-center gy-2">
            <div class="col-lg-7 col-md-6 col-12">
                <div class="topbar-contact-info">
                    <ul>
                        @if($web_setting?->phone)
                            <li>
                                <img src="{{ asset('Frontend/images/icon-phone-white.svg') }}" alt="">
                                <a href="tel:{{ preg_replace('/[^0-9+]/','',$web_setting->phone) }}">{{ $web_setting->phone }}</a>
                            </li>
                        @endif
                        @if($web_setting?->email)
                            <li>
                                <img src="{{ asset('Frontend/images/icon-mail-white.svg') }}" alt="">
                                <a href="mailto:{{ $web_setting->email }}">{{ $web_setting->email }}</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="col-lg-5 col-md-6 col-12">
                <div class="topbar-social-links topbar-right">
                    <ul>
                        @foreach(['facebook'=>'facebook-f','linkedin'=>'linkedin-in','youtube'=>'youtube','twitter'=>'x-twitter'] as $key=>$icon)
                            @if($web_setting?->$key)
                                <li>
                                    <a href="{{ $web_setting->$key }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($key) }}" title="{{ ucfirst($key) }}">
                                        <i class="fa-brands fa-{{ $icon }}"></i>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    @include('frontEnd.component.langSwitch', ['class' => 'd-inline-flex'])
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .topbar {
        overflow-x: clip;
    }

    .topbar-contact-info ul,
    .topbar-social-links ul {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px 16px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .topbar-contact-info li,
    .topbar-social-links li {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }

    .topbar-contact-info a {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 240px;
    }

    .topbar-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
    }

    @media (max-width: 767.98px) {
        .topbar {
            padding: 8px 0;
            font-size: 13px;
        }

        .topbar-contact-info ul {
            justify-content: center;
            gap: 6px 14px;
        }

        .topbar-contact-info a {
            max-width: 100%;
        }

        .topbar-right {
            justify-content: center;
            gap: 8px 12px;
        }

        .topbar-social-links ul {
            justify-content: center;
            gap: 8px;
        }
    }
</style>
<!-- Topbar Section End -->
@php
    $services = \App\Models\Service::where('status',1)->whereNull('parent_id')->latest()->get();
@endphp
<!-- Header Start -->
<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo Start -->
                <a class="navbar-brand" href="{{route('home')}}">
                    <img class="site-logo" src="{{ asset($web_setting->header_logo) }}" alt="Logo">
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
