@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2>Student Management</h2>
        <p class="text-muted">View and manage registered students.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.students.index') }}">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Search Student</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by name or email..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Email Verification</label>
                        <select name="verification" class="form-select">
                            <option value="">All Students</option>

                            <option value="verified"
                                {{ request('verification') === 'verified' ? 'selected' : '' }}>
                                Verified
                            </option>

                            <option value="unverified"
                                {{ request('verification') === 'unverified' ? 'selected' : '' }}>
                                Unverified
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
                        <th>Email</th>
                        <th>Email Verification</th>
                        <th>Registered Date</th>
                        <th width="250">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>
                            <td>{{ $student->id }}</td>

                            <td>{{ $student->name }}</td>

                            <td>{{ $student->email }}</td>

                            <td>
                                @if($student->email_verified_at)
                                    <span class="badge bg-success">
                                        Verified
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        Unverified
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $student->created_at?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('admin.students.show', $student->id) }}"
                                       class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('admin.students.edit', $student->id) }}"
                                       class="btn btn-sm btn-primary">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.students.destroy', $student->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this student?')">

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
                            <td colspan="6" class="text-center">
                                No students found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $students->links() }}

        </div>
    </div>

</div>
@endsection
