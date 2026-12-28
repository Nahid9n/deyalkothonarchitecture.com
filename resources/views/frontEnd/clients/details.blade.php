@extends('frontEnd.layout.app')
@section('title', $project->title)
@section('body')
<div class="page-header parallaxie"><div class="container"><div class="page-header-box"><h1>{{ $project->title }}</h1></div></div></div>
<div class="page-project-single"><div class="container"><div class="row">
<div class="col-lg-4"><div class="page-single-sidebar">
<div class="page-category-list project-category-list"><h3>Client</h3><ul>
@foreach(['Name'=>$project->client_name,'Category'=>$project->category,'Location'=>$project->location,'Year'=>$project->year] as $label=>$value)
@if($value)<li><strong>{{ $label }}:</strong> {{ $value }}</li>@endif
@endforeach
</ul>@if($project->client_details)<p>{!! nl2br(e($project->client_details)) !!}</p>@endif</div>
<a href="{{ route('contact') }}" class="btn-default">Contact Us</a></div></div>
<div class="col-lg-8"><div class="project-single-content">
<div class="page-single-image"><figure class="image-anime"><img src="{{ asset($project->image) }}" alt="{{ $project->title }}"></figure></div>
<div class="project-entry"><p>{!! nl2br(e($project->details ?: $project->description)) !!}</p></div>
<div class="row g-3">@foreach($project->images as $img)<div class="col-md-6"><a href="{{ asset($img->image) }}" target="_blank"><img class="img-fluid rounded" src="{{ asset($img->image) }}" alt="{{ $project->title }}"></a></div>@endforeach</div>
</div></div></div></div></div>
@endsection
