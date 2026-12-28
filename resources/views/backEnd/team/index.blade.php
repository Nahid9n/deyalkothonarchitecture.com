@extends('backEnd.layout.master')
@section('title', 'Team Management')
@section('body')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Team Members</h4>
    @can('team.create')
        <a href="{{ route('admin.team.create') }}" class="btn btn-secondary"><i class="ri-add-line"></i> Add Member</a>
    @endcan
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Order</th><th>Photo</th><th>Name</th><th>Designation</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse($teams as $team)
            <tr>
                <td>{{ $team->sort_order }}</td>
                <td><img src="{{ asset($team->image ?: 'default.jpg') }}" alt="{{ $team->name }}" width="45" height="45" class="rounded-circle" style="object-fit:cover"></td>
                <td>{{ $team->name }}</td>
                <td>{{ $team->designation }}</td>
                <td>
                    @can('team.edit')
                        <form action="{{ route('admin.team.status', $team->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $team->status ? 'btn-success' : 'btn-danger' }}">{{ $team->status ? 'Active' : 'Disabled' }}</button>
                        </form>
                    @else
                        {{ $team->status ? 'Active' : 'Disabled' }}
                    @endcan
                </td>
                <td class="text-end">
                    <div class="d-flex gap-1 justify-content-end">
                        @can('team.edit')
                            <a href="{{ route('admin.team.edit', $team->id) }}" class="btn btn-sm btn-success" title="Edit"><i class="ri-edit-line"></i></a>
                        @endcan
                        @can('team.delete')
                            <form action="{{ route('admin.team.delete', $team->id) }}" method="POST" onsubmit="return confirm('Delete this member?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="ri-delete-bin-line"></i></button>
                            </form>
                        @endcan
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-5 text-muted">No team members yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $teams->links('pagination::bootstrap-5') }}</div>
@endsection
