@extends('backEnd.layout.master')
@section('title', 'Services Page Content')
@section('body')
<h4 class="fw-bold mb-4">Services Page Content</h4>
@if($errors->any())
    <div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
@endif
<form action="{{ route('admin.service.page.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm p-4">
    @csrf @method('PUT')
    <div class="row g-3">
        @foreach($content as $key => $value)
            <div class="col-md-6">
                <label class="form-label" for="{{ $key }}">{{ \Illuminate\Support\Str::headline($key) }}{{ str_ends_with($key, 'points') || $key === 'footer_list' ? ' (one per line)' : '' }}</label>
                @if($key === 'image')
                    <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <img src="{{ asset($value) }}" alt="" width="120" class="mt-2 rounded">
                @else
                    <textarea id="{{ $key }}" name="{{ $key }}" rows="2" class="form-control">{{ old($key, $value) }}</textarea>
                @endif
            </div>
        @endforeach
    </div>
    <div class="mt-4"><button class="btn btn-primary">Save</button></div>
</form>
@endsection
