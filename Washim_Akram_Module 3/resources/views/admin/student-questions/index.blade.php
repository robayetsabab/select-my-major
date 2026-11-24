@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Questions Management</h2>

        <a href="{{ route('admin.student-questions.create') }}"
           class="btn btn-primary">
            Add Student Question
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
                  action="{{ route('admin.student-questions.index') }}">

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search name, subject or question..."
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
                        <label class="form-label">Answer Status</label>
                        <select name="answered" class="form-select">
                            <option value="">All</option>
                            <option value="1" {{ request('answered') === '1' ? 'selected' : '' }}>
                                Answered
                            </option>
                            <option value="0" {{ request('answered') === '0' ? 'selected' : '' }}>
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

                    <div class="col-md-2 d-flex align-items-end">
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
                        <th>Student Name</th>
                        <th>Subject</th>
                        <th>Subfield</th>
                        <th>Answer Status</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($studentQuestions as $studentQuestion)
                        <tr>
                            <td>{{ $studentQuestion->id }}</td>

                            <td>{{ $studentQuestion->name }}</td>

                            <td>{{ Str::limit($studentQuestion->subject, 50) }}</td>

                            <td>{{ $studentQuestion->subfield?->name ?? 'N/A' }}</td>

                            <td>
                                @if($studentQuestion->is_answered)
                                    <span class="badge bg-success">Answered</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>

                            <td>
                                @if($studentQuestion->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.student-questions.show', $studentQuestion->id) }}"
                                   class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.student-questions.edit', $studentQuestion->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.student-questions.destroy', $studentQuestion->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this question?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No student questions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{ $studentQuestions->links() }}

        </div>
    </div>

</div>
@endsection
