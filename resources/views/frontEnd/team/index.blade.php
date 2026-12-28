@extends('frontEnd.layout.app')
@section('title', 'Our Team')
@section('body')
    <div class="page-header parallaxie">
        <div class="container"><div class="row"><div class="col-lg-12"><div class="page-header-box">
            <h1 class="text-anime-style-3" data-cursor="-opaque">Our Team</h1>
            <nav class="wow fadeInUp"><ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Team</li>
            </ol></nav>
        </div></div></div></div>
    </div>
    @include('frontEnd.component.scrollingService', ['services' => $services])
    <div class="page-team">
        <div class="container"><div class="row">
            @forelse($teams as $team)
                <div class="col-xl-3 col-md-6">
                    <div class="team-item wow fadeInUp">
                        <div class="team-item-image">
                            <a href="{{ route('team.details', $team->slug) }}" data-cursor-text="View">
                                <figure><img src="{{ asset($team->image ?: 'default.jpg') }}" alt="{{ $team->name }}"></figure>
                            </a>
                        </div>
                        <div class="team-item-body">
                            <div class="team-item-content">
                                <h2><a href="{{ route('team.details', $team->slug) }}">{{ $team->name }}</a></h2>
                                <p>{{ $team->designation }}</p>
                            </div>
                            @if($team->socialLinks())
                                <div class="team-social-list"><ul>
                                    @foreach($team->socialLinks() as $icon => $url)
                                        <li><a href="{{ $url }}" target="_blank" rel="noopener"><i class="fa-brands fa-{{ $icon }}"></i></a></li>
                                    @endforeach
                                </ul></div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center"><p>Our team will be listed here soon.</p></div>
            @endforelse
        </div></div>
    </div>
@endsection
