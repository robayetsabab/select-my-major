@extends('layouts.app')

@section('title', 'Job Market Data')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Job Market Data Management</h2>

        <a href="{{ route('admin.job-market-data.create') }}"
           class="btn btn-primary">
            Add Job Market Data
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.job-market-data.index') }}">

                <div class="row g-3">

                    <div class="col-md-4">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search industry, job role or location"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="subfield_id" class="form-select">
                            <option value="">All Subfields</option>

                            @foreach($subfields as $subfield)
                                <option value="{{ $subfield->id }}"
                                    {{ request('subfield_id') == $subfield->id ? 'selected' : '' }}>
                                    {{ $subfield->name }} ({{ $subfield->major->name }})
                                </option>
                            @endforeach
                        </select>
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

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100">
                            Filter
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Industry</th>
                        <th>Job Role</th>
                        <th>Subfield</th>
                        <th>Major</th>
                        <th>Demand</th>
                        <th>Average Salary</th>
                        <th>Experience</th>
                        <th>Location</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jobMarketData as $data)
                        <tr>
                            <td>{{ $data->id }}</td>
                            <td>{{ $data->industry }}</td>
                            <td>{{ $data->job_role ?? 'N/A' }}</td>
                            <td>{{ $data->subfield->name }}</td>
                            <td>{{ $data->subfield->major->name }}</td>
                            <td>{{ $data->demand_level ?? 'N/A' }}</td>
                            <td>{{ $data->average_salary ?? 'N/A' }}</td>
                            <td>{{ $data->experience_level ?? 'N/A' }}</td>
                            <td>{{ $data->location ?? 'N/A' }}</td>
                            <td>{{ $data->data_year ?? 'N/A' }}</td>

                            <td>
                                @if($data->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.job-market-data.show', $data->id) }}"
                                       class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('admin.job-market-data.edit', $data->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.job-market-data.destroy', $data->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this data?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">
                                No job market data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{ $jobMarketData->links() }}

        </div>
    </div>

</div>
@endsection
