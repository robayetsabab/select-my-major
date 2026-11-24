@extends('layouts.app')

@section('title', 'Learning Roadmap Management')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Learning Roadmap Management</h2>
            <p class="text-muted">Manage learning steps under each subfield.</p>
        </div>

        <a href="{{ route('admin.roadmaps.create') }}"
           class="btn btn-primary">
            + Add New Roadmap
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.roadmaps.index') }}"
                  class="row g-3">

                <div class="col-md-4">
                    <input type="text" name="search"
                           class="form-control"
                           placeholder="Search roadmap..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="subfield_id" class="form-select">
                        <option value="">All Subfields</option>

                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ request('subfield_id') == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }} ({{ $subfield->major->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary">Search / Filter</button>

                    <a href="{{ route('admin.roadmaps.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Subfield</th>
                        <th>Major</th>
                        <th>Sequence</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roadmaps as $roadmap)
                        <tr>
                            <td>{{ $roadmap->id }}</td>
                            <td>{{ $roadmap->title }}</td>
                            <td>{{ $roadmap->subfield->name ?? 'N/A' }}</td>
                            <td>{{ $roadmap->subfield->major->name ?? 'N/A' }}</td>
                            <td>{{ $roadmap->sequence }}</td>
                            <td>{{ $roadmap->duration ?? 'N/A' }}</td>

                            <td>
                                @if($roadmap->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.roadmaps.show', $roadmap) }}"
                                   class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.roadmaps.edit', $roadmap) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.roadmaps.destroy', $roadmap) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this roadmap?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No roadmaps found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="card-body">
            {{ $roadmaps->links() }}
        </div>
    </div>

</div>
@endsection
