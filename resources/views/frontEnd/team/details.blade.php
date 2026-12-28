@extends('frontEnd.layout.app')
@section('title', $team->name)
@section('body')
    <div class="page-header parallaxie">
        <div class="container"><div class="row"><div class="col-lg-12"><div class="page-header-box">
            <h1 class="text-anime-style-3" data-cursor="-opaque">{{ $team->name }}</h1>
            <nav class="wow fadeInUp"><ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('team') }}">Team</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $team->name }}</li>
            </ol></nav>
        </div></div></div></div>
    </div>
    @include('frontEnd.component.scrollingService', ['services' => $services])
    <div class="page-team-single">
        <div class="container"><div class="row">
            <div class="col-lg-4"><div class="page-single-sidebar">
                <div class="team-single-image">
                    <figure class="image-anime reveal"><img src="{{ asset($team->image ?: 'default.jpg') }}" alt="{{ $team->name }}"></figure>
                </div>
                <div class="sidebar-cta-box wow fadeInUp">
                    <div class="icon-box"><img src="{{ asset('Frontend/images/icon-phone-white.svg') }}" alt=""></div>
                    <div class="sidebar-cta-content">
                        <h3>Contact Us Now!</h3>
                        <p>Have a project in mind or need expert advice on architecture and interior design?</p>
                        <h4><a href="{{ route('contact') }}">Send us a message</a></h4>
                    </div>
                </div>
            </div></div>
            <div class="col-lg-8"><div class="team-single-content">
                <div class="team-member-about">
                    <div class="section-title">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">About {{ $team->name }}</h2>
                        <p>{!! nl2br(e($team->about ?: $team->designation)) !!}</p>
                    </div>
                    <div class="team-contact-list wow fadeInUp">
                        @foreach([['Email Address', $team->email, 'icon-mail-white.svg'], ['Phone Number', $team->phone, 'icon-phone-white.svg'], ['Our Location', $team->location, 'icon-location-white.svg'], ['Working Hours', $team->working_hours, 'icon-clock.svg']] as [$label, $value, $icon])
                            @if($value)
                                <div class="team-contact-item">
                                    <div class="icon-box"><img src="{{ asset('Frontend/images/'.$icon) }}" alt=""></div>
                                    <div class="team-contact-item-content"><h3>{{ $label }}</h3><p>{{ $value }}</p></div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @if($team->expertise || $team->skillList())
                    <div class="team-member-expertise">
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Expertise</h2>
                            <p>{!! nl2br(e($team->expertise)) !!}</p>
                        </div>
                        <div class="team-expertise-body">
                            <div class="team-expertise-skills-list">
                                @foreach($team->skillList() as $skill)
                                    <div class="skills-progress-bar">
                                        <div class="skillbar" data-percent="{{ $skill['percent'] }}%">
                                            <div class="skill-data">
                                                <div class="skill-title">{{ $skill['name'] }}</div>
                                                <div class="skill-no">{{ $skill['percent'] }}%</div>
                                            </div>
                                            <div class="skill-progress"><div class="count-bar"></div></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div></div>
        </div></div>
    </div>
@endsection
