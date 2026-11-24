@extends('layouts.app')

@section('title', 'View Job Market Data')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Job Market Data Details</h2>

        <a href="{{ route('admin.job-market-data.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">
            Job Market Data Information
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">ID</th>
                    <td>{{ $jobMarketData->id }}</td>
                </tr>

                <tr>
                    <th>Industry</th>
                    <td>{{ $jobMarketData->industry }}</td>
                </tr>

                <tr>
                    <th>Job Role</th>
                    <td>{{ $jobMarketData->job_role ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Major</th>
                    <td>{{ $jobMarketData->subfield->major->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $jobMarketData->subfield->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $jobMarketData->description ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Demand Level</th>
                    <td>{{ $jobMarketData->demand_level ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Average Salary</th>
                    <td>{{ $jobMarketData->average_salary ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Experience Level</th>
                    <td>{{ $jobMarketData->experience_level ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Location</th>
                    <td>{{ $jobMarketData->location ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Data Year</th>
                    <td>{{ $jobMarketData->data_year ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($jobMarketData->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $jobMarketData->created_at }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $jobMarketData->updated_at }}</td>
                </tr>

            </table>

            <a href="{{ route('admin.job-market-data.edit', $jobMarketData->id) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.job-market-data.index') }}"
               class="btn btn-secondary">
                Back to List
            </a>

        </div>
    </div>

</div>
@endsection
