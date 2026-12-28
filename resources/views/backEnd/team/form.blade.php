@extends('backEnd.layout.master')
@section('title', $team->exists ? 'Edit Member' : 'Add Member')
@section('body')
<h4 class="fw-bold mb-4">{{ $team->exists ? 'Edit Member' : 'Add Member' }}</h4>
@if($errors->any())
    <div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
@endif
<form action="{{ $team->exists ? route('admin.team.update', $team->id) : route('admin.team.store') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm p-4">
    @csrf
    @if($team->exists) @method('PUT') @endif
    <div class="row g-3">
        @foreach(['name' => 'Name *', 'designation' => 'Designation *', 'email' => 'Email', 'phone' => 'Phone', 'location' => 'Location', 'working_hours' => 'Working Hours', 'facebook' => 'Facebook URL', 'instagram' => 'Instagram URL', 'linkedin' => 'LinkedIn URL', 'dribbble' => 'Dribbble URL'] as $field => $label)
            <div class="col-md-6">
                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                <input type="text" id="{{ $field }}" name="{{ $field }}" class="form-control" value="{{ old($field, $team->$field) }}" @required(in_array($field, ['name', 'designation']))>
            </div>
        @endforeach
        @foreach(['about' => 'About', 'expertise' => 'Expertise', 'skills' => 'Skills (one per line, e.g. Residential Design: 85)'] as $field => $label)
            <div class="col-12">
                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                <textarea id="{{ $field }}" name="{{ $field }}" rows="4" class="form-control">{{ old($field, $team->$field) }}</textarea>
            </div>
        @endforeach
        <div class="col-md-6">
            <label class="form-label" for="image">Photo (max 2 MB)</label>
            <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            @if($team->image)<img src="{{ asset($team->image) }}" alt="" width="90" class="mt-2 rounded">@endif
        </div>
        <div class="col-md-3">
            <label class="form-label" for="sort_order">Sort Order</label>
            <input type="number" min="0" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $team->sort_order) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="1" @selected(old('status', $team->status) == 1)>Active</option>
                <option value="0" @selected(old('status', $team->status) == 0)>Disabled</option>
            </select>
        </div>
    </div>
    <div class="mt-4">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('admin.team.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
@endsection
