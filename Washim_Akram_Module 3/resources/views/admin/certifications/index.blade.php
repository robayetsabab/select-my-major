@extends('layouts.app')

@section('title', 'Certification Management')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Certification Management</h2>

        <a href="{{ route('admin.certifications.create') }}"
           class="btn btn-primary">
            Add Certification
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.certifications.index') }}">

                <div class="row g-3">

                    <div class="col-md-4">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search certification..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="subfield_id" class="form-select">
                            <option value="">All Subfields</option>

                            @foreach($subfields as $subfield)
                                <option value="{{ $subfield->id }}"
                                    {{ request('subfield_id') == $subfield->id ? 'selected' : '' }}>
                                    {{ $subfield->name }} - {{ $subfield->major->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>

                            <option value="1"
                                {{ request('status') === '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ request('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            Search
                        </button>

                        <a href="{{ route('admin.certifications.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Certification Name</th>
                        <th>Provider</th>
                        <th>Subfield</th>
                        <th>Major</th>
                        <th>Level</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($certifications as $certification)
                        <tr>
                            <td>{{ $certification->id }}</td>

                            <td>{{ $certification->name }}</td>

                            <td>{{ $certification->provider ?? 'N/A' }}</td>

                            <td>{{ $certification->subfield->name ?? 'N/A' }}</td>

                            <td>{{ $certification->subfield->major->name ?? 'N/A' }}</td>

                            <td>{{ $certification->level ?? 'N/A' }}</td>

                            <td>{{ number_format((float) $certification->price, 2) }}</td>

                            <td>
                                @if($certification->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.certifications.show', $certification) }}"
                                       class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('admin.certifications.edit', $certification->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.certifications.destroy', $certification->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this certification?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                No certifications found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $certifications->links() }}
    </div>

</div>
@endsection
