@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Feedback Details</h2>

        <div>
            <a href="{{ route('admin.feedback.edit', $feedback) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.feedback.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Feedback Information
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="25%">ID</th>
                    <td>{{ $feedback->id }}</td>
                </tr>

                <tr>
                    <th>Student User ID</th>
                    <td>{{ $feedback->user_id ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>{{ $feedback->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $feedback->email ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subject</th>
                    <td>{{ $feedback->subject }}</td>
                </tr>

                <tr>
                    <th>Feedback Message</th>
                    <td>{{ $feedback->message }}</td>
                </tr>

                <tr>
                    <th>Admin Response</th>
                    <td>{{ $feedback->admin_response ?? 'No response yet' }}</td>
                </tr>

                <tr>
                    <th>Review Status</th>
                    <td>
                        @if($feedback->is_reviewed)
                            <span class="badge bg-success">Reviewed</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending Review</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($feedback->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $feedback->created_at->format('d M Y, h:i A') }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $feedback->updated_at->format('d M Y, h:i A') }}</td>
                </tr>

            </table>

        </div>
    </div>

</div>
@endsection
