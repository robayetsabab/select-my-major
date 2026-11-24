@extends('layouts.app')

@section('title', 'Major Management')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Major Management</h2>
            <p class="text-muted">Manage all available majors.</p>
        </div>

        <a href="{{ route('admin.majors.create') }}"
           class="btn btn-primary">
            + Add New Major
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.majors.index') }}"
                  class="row g-3">

                <div class="col-md-6">
                    <input type="text" name="search"
                           class="form-control"
                           placeholder="Search major name..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary">Search / Filter</button>
                    <a href="{{ route('admin.majors.index') }}"
                       class="btn btn-secondary">Reset</a>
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
                        <th>Major Name</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($majors as $major)
                        <tr>
                            <td>{{ $major->id }}</td>
                            <td>{{ $major->name }}</td>
                            <td>{{ $major->slug }}</td>
                            <td>
                                @if($major->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $major->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.majors.show', $major) }}"
                                   class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.majors.edit', $major) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.majors.destroy', $major) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this major?')">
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
                            <td colspan="6" class="text-center py-4">
                                No majors found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $majors->links() }}
        </div>
    </div>

</div>
@endsection
