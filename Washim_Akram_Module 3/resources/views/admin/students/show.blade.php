@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Details</h2>

        <a href="{{ route('admin.students.index') }}"
           class="btn btn-secondary">
            Back to Students
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            Student Information
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">Student ID</th>
                    <td>{{ $student->id }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>{{ $student->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $student->email }}</td>
                </tr>

                <tr>
                    <th>Role</th>
                    <td>
                        <span class="badge bg-primary">
                            {{ ucfirst($student->role) }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Email Verification</th>
                    <td>
                        @if($student->email_verified_at)
                            <span class="badge bg-success">Verified</span>
                        @else
                            <span class="badge bg-warning text-dark">Unverified</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Registered At</th>
                    <td>
                        {{ $student->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <th>Last Updated</th>
                    <td>
                        {{ $student->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </td>
                </tr>

            </table>

        </div>
    </div>

</div>
@endsection
