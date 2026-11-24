@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Subfield Details</h2>

        <a href="{{ route('admin.subfields.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Subfield Information</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">ID</th>
                    <td>{{ $subfield->id }}</td>
                </tr>

                <tr>
                    <th>Subfield Name</th>
                    <td>{{ $subfield->name }}</td>
                </tr>

                <tr>
                    <th>Major</th>
                    <td>{{ $subfield->major->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Slug</th>
                    <td>{{ $subfield->slug ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $subfield->description ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($subfield->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $subfield->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $subfield->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

            </table>

            <a href="{{ route('admin.subfields.edit', $subfield) }}"
               class="btn btn-primary">
                Edit Subfield
            </a>

            <a href="{{ route('admin.subfields.index') }}"
               class="btn btn-secondary">
                Back to List
            </a>

        </div>
    </div>

</div>
@endsection
