@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Feedback Management</h2>

        <a href="{{ route('admin.feedback.create') }}"
           class="btn btn-primary">
            Add Feedback
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.feedback.index') }}"
          class="card card-body mb-4">

        <div class="row g-3">

            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search name, email, subject..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="reviewed" class="form-select">
                    <option value="">All Review Status</option>
                    <option value="1" {{ request('reviewed') === '1' ? 'selected' : '' }}>
                        Reviewed
                    </option>
                    <option value="0" {{ request('reviewed') === '0' ? 'selected' : '' }}>
                        Pending Review
                    </option>
                </select>
            </div>

            <div class="col-md-2">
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

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="{{ route('admin.feedback.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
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
                        <th>Subject</th>
                        <th>Review Status</th>
                        <th>Status</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($feedbacks as $feedback)
                        <tr>
                            <td>{{ $feedback->id }}</td>

                            <td>{{ $feedback->name }}</td>

                            <td>{{ $feedback->subject }}</td>

                            <td>
                                @if($feedback->is_reviewed)
                                    <span class="badge bg-success">Reviewed</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>

                            <td>
                                @if($feedback->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.feedback.show', $feedback) }}"
                                   class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.feedback.edit', $feedback) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.feedback.destroy', $feedback) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this feedback?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No feedback found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{ $feedbacks->links() }}

        </div>
    </div>

</div>
@endsection
