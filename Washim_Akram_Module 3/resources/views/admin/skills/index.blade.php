@extends('layouts.app')

@section('title', 'Skills Management')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Skills Management</h2>
            <p class="text-muted">Manage skills under each subfield.</p>
        </div>

        <a href="{{ route('admin.skills.create') }}"
           class="btn btn-primary">
            + Add New Skill
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.skills.index') }}"
                  class="row g-3">

                <div class="col-md-4">
                    <input type="text" name="search"
                           class="form-control"
                           placeholder="Search skill..."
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

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary">Search / Filter</button>

                    <a href="{{ route('admin.skills.index') }}"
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
                        <th>Skill Name</th>
                        <th>Subfield</th>
                        <th>Major</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($skills as $skill)
                        <tr>
                            <td>{{ $skill->id }}</td>
                            <td>{{ $skill->name }}</td>
                            <td>{{ $skill->subfield->name ?? 'N/A' }}</td>
                            <td>{{ $skill->subfield->major->name ?? 'N/A' }}</td>
                            <td>{{ $skill->slug }}</td>

                            <td>
                                @if($skill->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.skills.show', $skill) }}"
                                   class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.skills.edit', $skill) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.skills.destroy', $skill) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this skill?')">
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
                            <td colspan="7" class="text-center py-4">
                                No skills found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="card-body">
            {{ $skills->links() }}
        </div>
    </div>

</div>
@endsection
