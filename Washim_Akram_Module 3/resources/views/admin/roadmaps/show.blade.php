@extends('layouts.app')

@section('title', 'Roadmap Details')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Roadmap Details</h2>

        <a href="{{ route('admin.roadmaps.index') }}"
           class="btn btn-secondary">
            Back to List
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Learning Roadmap Information</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">ID</th>
                    <td>{{ $roadmap->id }}</td>
                </tr>

                <tr>
                    <th>Title</th>
                    <td>{{ $roadmap->title }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $roadmap->subfield->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Major</th>
                    <td>{{ $roadmap->subfield->major->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $roadmap->description ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Sequence</th>
                    <td>{{ $roadmap->sequence }}</td>
                </tr>

                <tr>
                    <th>Duration</th>
                    <td>{{ $roadmap->duration ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($roadmap->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $roadmap->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $roadmap->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

            </table>

            <a href="{{ route('admin.roadmaps.edit', $roadmap) }}"
               class="btn btn-primary">
                Edit Roadmap
            </a>

            <a href="{{ route('admin.roadmaps.index') }}"
               class="btn btn-secondary">
                Back to List
            </a>

        </div>
    </div>

</div>
@endsection
