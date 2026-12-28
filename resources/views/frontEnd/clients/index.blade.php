@extends('frontEnd.layout.app')
@section('title','Clients')
@section('body')
<div class="page-header parallaxie"><div class="container"><div class="page-header-box"><h1 class="text-anime-style-3">Our Clients</h1></div></div></div>
<div class="page-projects"><div class="container"><div class="row">
@forelse($projects as $p)
<div class="col-xl-4 col-md-6"><div class="project-item wow fadeInUp">
<div class="project-item-image"><figure><a href="{{ route('clients.details',$p->slug) }}"><img src="{{ asset($p->image) }}" alt="{{ $p->title }}"></a></figure></div>
<div class="project-item-content"><h3><a href="{{ route('clients.details',$p->slug) }}">{{ $p->title }}</a></h3>
<p><strong>{{ $p->client_name }}</strong><br>{{ collect([$p->category,$p->location,$p->year])->filter()->join(' · ') }}</p>
@if($p->description)<p>{{ $p->description }}</p>@endif</div></div></div>
@empty<p class="text-center">No projects added yet.</p>@endforelse
</div>{{ $projects->links('pagination::bootstrap-5') }}</div></div>
@endsection
