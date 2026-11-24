@extends('layouts.app')

@section('title', 'Certification Details')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Certification Details</h2>

        <div>
            <a href="{{ route('admin.certifications.edit', $certification) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.certifications.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Certification Information</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="25%">ID</th>
                    <td>{{ $certification->id }}</td>
                </tr>

                <tr>
                    <th>Certification Name</th>
                    <td>{{ $certification->name }}</td>
                </tr>

                <tr>
                    <th>Provider</th>
                    <td>{{ $certification->provider ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Major</th>
                    <td>{{ $certification->subfield->major->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $certification->subfield->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $certification->description ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Level</th>
                    <td>{{ $certification->level ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Price</th>
                    <td>{{ number_format((float) $certification->price, 2) }}</td>
                </tr>

                <tr>
                    <th>Certification URL</th>
                    <td>
                        @if($certification->certification_url)
                            <a href="{{ $certification->certification_url }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                Visit Certification
                            </a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($certification->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $certification->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $certification->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

            </table>

        </div>
    </div>

</div>
@endsection
