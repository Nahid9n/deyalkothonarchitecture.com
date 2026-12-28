@extends('backEnd.layout.master')

@section('title', 'Home Page')

@section('body')
    <h4 class="mb-1">Home Page</h4>
    <p class="text-muted">List fields: one item per line. Services, projects, testimonials, FAQs, blogs and the hero slider come from their own menus.</p>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.home.page.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @foreach(\App\Models\HomePageSetting::GROUPS as $group => $fields)
            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0">{{ $group }}</h5></div>
                <div class="card-body row g-3">
                    @foreach($fields as $key => $default)
                        <div class="col-md-6">
                            <label class="form-label" for="{{ $key }}">{{ \Illuminate\Support\Str::headline($key) }}</label>
                            @if(\App\Models\HomePageSetting::isImage($key))
                                <input type="file" class="form-control" id="{{ $key }}" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp">
                                <img src="{{ asset($content[$key]) }}" alt="" loading="lazy" class="mt-2 rounded bg-secondary p-1" style="height:60px">
                            @elseif(str_ends_with($key, '_text') || str_ends_with($key, '_points') || str_ends_with($key, '_benefits'))
                                <textarea class="form-control" rows="3" id="{{ $key }}" name="{{ $key }}">{{ old($key, $content[$key]) }}</textarea>
                            @else
                                <input type="text" class="form-control" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $content[$key]) }}">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
        <button type="submit" class="btn btn-primary mb-4">Save</button>
    </form>
@endsection
