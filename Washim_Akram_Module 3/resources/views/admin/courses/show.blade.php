@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Course Details</h2>

        <div>
            <a href="{{ route('admin.courses.edit', $course) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.courses.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Course Information</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="25%">ID</th>
                    <td>{{ $course->id }}</td>
                </tr>

                <tr>
                    <th>Course Name</th>
                    <td>{{ $course->name }}</td>
                </tr>

                <tr>
                    <th>Provider</th>
                    <td>{{ $course->provider ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Major</th>
                    <td>{{ $course->subfield->major->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $course->subfield->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $course->description ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Duration</th>
                    <td>{{ $course->duration ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Price</th>
                    <td>{{ number_format($course->price, 2) }}</td>
                </tr>

                <tr>
                    <th>Course URL</th>
                    <td>
                        @if($course->course_url)
                            <a href="{{ $course->course_url }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                Visit Course
                            </a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($course->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $course->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $course->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

            </table>

        </div>
    </div>

</div>
@endsection
