@extends('layouts.app')

@section('title', 'Career Opportunities')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Career Opportunities Management</h2>

        <a href="{{ route('admin.career-opportunities.create') }}"
           class="btn btn-primary">
            Add Career Opportunity
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.career-opportunities.index') }}">
                <div class="row g-3">

                    <div class="col-md-4">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search job title..."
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
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="{{ route('admin.career-opportunities.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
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
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Subfield</th>
                        <th>Major</th>
                        <th>Job Type</th>
                        <th>Experience</th>
                        <th>Salary Range</th>
                        <th>Status</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($careerOpportunities as $opportunity)
                        <tr>
                            <td>{{ $opportunity->id }}</td>

                            <td>{{ $opportunity->job_title }}</td>

                            <td>{{ $opportunity->company ?? 'N/A' }}</td>

                            <td>{{ $opportunity->subfield->name ?? 'N/A' }}</td>

                            <td>{{ $opportunity->subfield->major->name ?? 'N/A' }}</td>

                            <td>{{ $opportunity->job_type ?? 'N/A' }}</td>

                            <td>{{ $opportunity->experience_level ?? 'N/A' }}</td>

                            <td>{{ $opportunity->salary_range ?? 'N/A' }}</td>

                            <td>
                                @if($opportunity->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.career-opportunities.show', $opportunity) }}"
                                       class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('admin.career-opportunities.edit', $opportunity) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.career-opportunities.destroy', $opportunity) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this career opportunity?')">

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
                            <td colspan="10" class="text-center py-4">
                                No career opportunities found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

            {{ $careerOpportunities->links() }}

        </div>
    </div>

</div>
@endsection
