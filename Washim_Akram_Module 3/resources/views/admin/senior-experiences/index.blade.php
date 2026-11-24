@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Senior Experiences Management</h2>
        <a href="{{ route('admin.senior-experiences.create') }}" class="btn btn-primary">
            Add Senior Experience
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.senior-experiences.index') }}" class="card card-body mb-4">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control"
                       placeholder="Name, title, company..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Subfield</label>
                <select name="subfield_id" class="form-select">
                    <option value="">All Subfields</option>
                    @foreach($subfields as $subfield)
                        <option value="{{ $subfield->id }}"
                            @selected(request('subfield_id') == $subfield->id)>
                            {{ $subfield->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Approval</label>
                <select name="approval" class="form-select">
                    <option value="">All</option>
                    <option value="approved" @selected(request('approval') === 'approved')>Approved</option>
                    <option value="pending" @selected(request('approval') === 'pending')>Pending</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-dark w-100">Go</button>
            </div>

        </div>
    </form>

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Title</th>
                        <th>Subfield</th>
                        <th>Company</th>
                        <th>Approval</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($experiences as $experience)
                        <tr>
                            <td>{{ $experience->id }}</td>
                            <td>{{ $experience->name }}</td>
                            <td>{{ $experience->title }}</td>
                            <td>{{ $experience->subfield?->name ?? 'N/A' }}</td>
                            <td>{{ $experience->company ?? 'N/A' }}</td>

                            <td>
                                @if($experience->is_approved)
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>

                            <td>
                                @if($experience->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.senior-experiences.show', $experience) }}"
                                       class="btn btn-sm btn-info">View</a>

                                    <a href="{{ route('admin.senior-experiences.edit', $experience) }}"
                                       class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.senior-experiences.destroy', $experience) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this experience?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No senior experiences found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $experiences->links() }}

        </div>
    </div>

</div>
@endsection
