@extends('backEnd.layout.master')
@section('title', 'Client Projects')
@section('body')
<div class="container-fluid py-3">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form class="card card-body mb-3" method="post" enctype="multipart/form-data" action="{{ route('admin.client.save', $edit->id ?? null) }}">
@csrf<div class="row g-3">
<div class="col-md-4"><label class="form-label">Client name *</label><input type="text" name="client_name" class="form-control" value="{{ old('client_name', $edit->client_name ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Project title *</label><input type="text" name="title" class="form-control" value="{{ old('title', $edit->title ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Category</label><input type="text" name="category" class="form-control" value="{{ old('category', $edit->category ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Location</label><input type="text" name="location" class="form-control" value="{{ old('location', $edit->location ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Year</label><input type="text" name="year" class="form-control" value="{{ old('year', $edit->year ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Serial</label><input type="number" name="serial" class="form-control" value="{{ old('serial', $edit->serial ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Thumbnail {{ $edit ? '' : '*' }}</label><input type="file" name="image" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="1">Active</option><option value="0" @selected($edit && !$edit->status)>Hidden</option></select></div>
<div class="col-12"><label class="form-label">Project images (একাধিক)</label><input type="file" name="images[]" multiple class="form-control">@if($edit)@foreach($edit->images as $img)<label class="me-3 mt-2"><img src="{{ asset($img->image) }}" width="70" alt=""> <input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> Remove</label>@endforeach @endif</div>
<div class="col-12"><label class="form-label">Client details</label><textarea name="client_details" rows="3" class="form-control">{{ old('client_details', $edit->client_details ?? '') }}</textarea></div>
<div class="col-12"><label class="form-label">Project details</label><textarea name="details" rows="8" class="form-control">{{ old('details', $edit->details ?? '') }}</textarea></div>
<div class="col-12"><label class="form-label">Short description</label><textarea name="description" class="form-control">{{ old('description', $edit->description ?? '') }}</textarea></div>
<div class="col-12"><button class="btn btn-primary">{{ $edit ? 'Update' : 'Add' }}</button></div></div></form>
<div class="card card-body table-responsive"><table class="table align-middle">
<tr><th>Image</th><th>Client</th><th>Project</th><th>Status</th><th></th></tr>
@foreach($projects as $p)<tr>
<td><img src="{{ asset($p->image) }}" width="70" alt=""></td><td>{{ $p->client_name }}</td><td>{{ $p->title }}</td><td>{{ $p->status ? 'Active' : 'Hidden' }}</td>
<td><a class="btn btn-sm btn-info" href="?edit={{ $p->id }}">Edit</a>
<form class="d-inline" method="post" action="{{ route('admin.client.delete', $p->id) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@endforeach
</table>{{ $projects->links() }}</div></div>
@endsection
