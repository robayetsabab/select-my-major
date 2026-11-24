@extends('layouts.app')

@section('title', 'Skill Details')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Skill Details</h2>

        <a href="{{ route('admin.skills.index') }}"
           class="btn btn-secondary">
            Back to List
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Skill Information</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">ID</th>
                    <td>{{ $skill->id }}</td>
                </tr>

                <tr>
                    <th>Skill Name</th>
                    <td>{{ $skill->name }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $skill->subfield->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Major</th>
                    <td>{{ $skill->subfield->major->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Slug</th>
                    <td>{{ $skill->slug ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $skill->description ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($skill->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $skill->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $skill->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

            </table>

            <a href="{{ route('admin.skills.edit', $skill) }}"
               class="btn btn-primary">
                Edit Skill
            </a>

            <a href="{{ route('admin.skills.index') }}"
               class="btn btn-secondary">
                Back to List
            </a>

        </div>
    </div>

</div>
@endsection
