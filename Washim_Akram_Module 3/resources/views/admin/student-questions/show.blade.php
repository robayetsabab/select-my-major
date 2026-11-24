@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Question Details</h2>

        <div>
            <a href="{{ route('admin.student-questions.edit', $studentQuestion->id) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.student-questions.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="200">ID</th>
                    <td>{{ $studentQuestion->id }}</td>
                </tr>

                <tr>
                    <th>Student User ID</th>
                    <td>{{ $studentQuestion->user_id ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Student Name</th>
                    <td>{{ $studentQuestion->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $studentQuestion->email ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $studentQuestion->subfield?->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subject</th>
                    <td>{{ $studentQuestion->subject }}</td>
                </tr>

                <tr>
                    <th>Question</th>
                    <td>{{ $studentQuestion->question }}</td>
                </tr>

                <tr>
                    <th>Answer</th>
                    <td>{{ $studentQuestion->answer ?? 'Not answered yet' }}</td>
                </tr>

                <tr>
                    <th>Answer Status</th>
                    <td>
                        @if($studentQuestion->is_answered)
                            <span class="badge bg-success">Answered</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($studentQuestion->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $studentQuestion->created_at->format('d M Y, h:i A') }}</td>
                </tr>

            </table>

        </div>
    </div>

</div>
@endsection
