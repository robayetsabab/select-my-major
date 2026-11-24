@extends('layouts.app')

@section('title', 'View Career Story')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Career Story Details</h2>

        <a href="{{ route('admin.career-stories.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">
            Career Story Information
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">ID</th>
                    <td>{{ $careerStory->id }}</td>
                </tr>

                <tr>
                    <th>Title</th>
                    <td>{{ $careerStory->title }}</td>
                </tr>

                <tr>
                    <th>Author Name</th>
                    <td>{{ $careerStory->author_name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>User</th>
                    <td>{{ $careerStory->user?->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Major</th>
                    <td>{{ $careerStory->subfield?->major?->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $careerStory->subfield?->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Career Role</th>
                    <td>{{ $careerStory->career_role ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Company</th>
                    <td>{{ $careerStory->company ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Experience Level</th>
                    <td>{{ $careerStory->experience_level ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Story</th>
                    <td style="white-space: pre-wrap;">{{ $careerStory->story }}</td>
                </tr>

                <tr>
                    <th>Approval Status</th>
                    <td>
                        @if($careerStory->is_approved)
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Active Status</th>
                    <td>
                        @if($careerStory->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $careerStory->created_at }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $careerStory->updated_at }}</td>
                </tr>

            </table>

            <a href="{{ route('admin.career-stories.edit', $careerStory->id) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.career-stories.index') }}"
               class="btn btn-secondary">
                Back to List
            </a>

        </div>
    </div>

</div>
@endsection
