@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Senior Experience Details</h2>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.senior-experiences.edit', $seniorExperience) }}"
               class="btn btn-warning">Edit</a>

            <a href="{{ route('admin.senior-experiences.index') }}"
               class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">{{ $seniorExperience->title }}</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th width="30%">ID</th>
                    <td>{{ $seniorExperience->id }}</td>
                </tr>

                <tr>
                    <th>Senior Name</th>
                    <td>{{ $seniorExperience->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $seniorExperience->email ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Designation</th>
                    <td>{{ $seniorExperience->designation ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Company</th>
                    <td>{{ $seniorExperience->company ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Experience Level</th>
                    <td>{{ $seniorExperience->experience_level ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $seniorExperience->subfield?->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $seniorExperience->description }}</td>
                </tr>

                <tr>
                    <th>Advice for Students</th>
                    <td>{{ $seniorExperience->advice ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Approval Status</th>
                    <td>
                        @if($seniorExperience->is_approved)
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Active Status</th>
                    <td>
                        @if($seniorExperience->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $seniorExperience->created_at?->format('d M Y, h:i A') }}</td>
                </tr>

                <tr>
                    <th>Last Updated</th>
                    <td>{{ $seniorExperience->updated_at?->format('d M Y, h:i A') }}</td>
                </tr>
            </table>

        </div>
    </div>

</div>
@endsection
