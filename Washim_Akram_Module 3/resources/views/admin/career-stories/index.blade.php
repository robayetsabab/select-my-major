@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Career Stories Management</h2>

        <a href="{{ route('admin.career-stories.create') }}"
           class="btn btn-primary">
            Add Career Story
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
                  action="{{ route('admin.career-stories.index') }}">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search title, author, role..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Subfield</label>
                        <select name="subfield_id" class="form-select">
                            <option value="">All Subfields</option>

                            @foreach($subfields as $subfield)
                                <option value="{{ $subfield->id }}"
                                    {{ request('subfield_id') == $subfield->id ? 'selected' : '' }}>
                                    {{ $subfield->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Approval</label>
                        <select name="approval" class="form-select">
                            <option value="">All</option>
                            <option value="1" {{ request('approval') === '1' ? 'selected' : '' }}>
                                Approved
                            </option>
                            <option value="0" {{ request('approval') === '0' ? 'selected' : '' }}>
                                Pending
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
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
                        <th>Title</th>
                        <th>Author</th>
                        <th>Career Role</th>
                        <th>Company</th>
                        <th>Subfield</th>
                        <th>Major</th>
                        <th>Approval</th>
                        <th>Status</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($careerStories as $story)
                        <tr>
                            <td>{{ $story->id }}</td>
                            <td>{{ $story->title }}</td>
                            <td>{{ $story->author_name ?? 'N/A' }}</td>
                            <td>{{ $story->career_role ?? 'N/A' }}</td>
                            <td>{{ $story->company ?? 'N/A' }}</td>
                            <td>{{ $story->subfield?->name ?? 'N/A' }}</td>
                            <td>{{ $story->subfield?->major?->name ?? 'N/A' }}</td>

                            <td>
                                @if($story->is_approved)
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>

                            <td>
                                @if($story->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.career-stories.show', $story->id) }}"
                                       class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('admin.career-stories.edit', $story->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.career-stories.destroy', $story->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this story?')">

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
                            <td colspan="10" class="text-center">
                                No career stories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{ $careerStories->links() }}

        </div>
    </div>

</div>
@endsection
