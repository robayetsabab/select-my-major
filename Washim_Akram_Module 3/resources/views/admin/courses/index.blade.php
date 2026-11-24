@extends('layouts.app')

@section('title', 'Course Management')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Course Management</h2>
            <p class="text-muted">Manage courses for each subfield.</p>
        </div>

        <a href="{{ route('admin.courses.create') }}"
           class="btn btn-primary">
            + Add New Course
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.courses.index') }}"
                  class="row g-3">

                <div class="col-md-4">
                    <input type="text" name="search"
                           class="form-control"
                           placeholder="Search course..."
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

                    <a href="{{ route('admin.courses.index') }}"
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
                        <th>Course Name</th>
                        <th>Provider</th>
                        <th>Subfield</th>
                        <th>Major</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->provider ?? 'N/A' }}</td>
                            <td>{{ $course->subfield->name ?? 'N/A' }}</td>
                            <td>{{ $course->subfield->major->name ?? 'N/A' }}</td>
                            <td>{{ $course->duration ?? 'N/A' }}</td>
                            <td>{{ number_format((float) $course->price, 2) }}</td>

                            <td>
                                @if($course->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.courses.show', $course) }}"
                                   class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.courses.edit', $course) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.courses.destroy', $course) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this course?')">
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
                            <td colspan="9" class="text-center py-4">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="card-body">
            {{ $courses->links() }}
        </div>
    </div>

</div>
@endsection
