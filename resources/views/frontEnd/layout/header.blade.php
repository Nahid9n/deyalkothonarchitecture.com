<!-- Topbar Section Start -->
<div class="topbar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-6">
                <!-- Topbar Contact Information Start -->
                <div class="topbar-contact-info">
                    <ul>
                        <li><img src="{{asset('/Frontend/')}}/images/icon-phone-white.svg" alt=""> <a href="tel:123456789">+(123) 456-789</a></li>
                        <li><img src="{{asset('/Frontend/')}}/images/icon-mail-white.svg" alt=""> <a href="mailto:info@domainname.com">info@domainname.com</a></li>
                    </ul>
                </div>
                <!-- Topbar Contact Information End -->
            </div>

            <div class="col-lg-5 col-md-6">
                <!-- Topbar Social Links Start -->
                <div class="topbar-social-links">
                    <ul>
                        <li><a href="#"><i class="fa-brands fa-instagram"></i>Instagram</a></li>
                        <li><a href="#"><i class="fa-brands fa-facebook-f"></i>Facebook</a></li>
                        <li><a href="#"><i class="fa-brands fa-dribbble"></i>Dribbble</a></li>
                    </ul>
                </div>
                <!-- Topbar Social Links End -->
            </div>
        </div>
    </div>
</div>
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
                            <li class="nav-item"><a class="nav-link" href="{{route('articles')}}">Clients</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{route('articles')}}">Teams</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{route('contact')}}">Contact Us</a></li>
                        </ul>
                    </div>

                    <!-- Header Btn Start -->
                    <div class="header-btn">
                        <a href="contact.html" class="btn-default">Contact Us</a>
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
