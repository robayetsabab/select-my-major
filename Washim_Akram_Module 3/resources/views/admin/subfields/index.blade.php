@extends('layouts.app')

@section('title', 'Subfield Management')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Subfield Management</h2>
            <p class="text-muted">Manage subfields under each major.</p>
        </div>

        <a href="{{ route('admin.subfields.create') }}"
           class="btn btn-primary">
            + Add New Subfield
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.subfields.index') }}"
                  class="row g-3">

                <div class="col-md-4">
                    <input type="text" name="search"
                           class="form-control"
                           placeholder="Search subfield..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="major_id" class="form-select">
                        <option value="">All Majors</option>
                        @foreach($majors as $major)
                            <option value="{{ $major->id }}"
                                {{ request('major_id') == $major->id ? 'selected' : '' }}>
                                {{ $major->name }}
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
                    <a href="{{ route('admin.subfields.index') }}"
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
                        <th>Subfield Name</th>
                        <th>Major</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subfields as $subfield)
                        <tr>
                            <td>{{ $subfield->id }}</td>
                            <td>{{ $subfield->name }}</td>
                            <td>{{ $subfield->major->name }}</td>
                            <td>{{ $subfield->slug }}</td>
                            <td>
                                @if($subfield->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.subfields.show', $subfield) }}"
                                   class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.subfields.edit', $subfield) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.subfields.destroy', $subfield) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this subfield?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No subfields found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $subfields->links() }}
        </div>
    </div>

</div>
@endsection
