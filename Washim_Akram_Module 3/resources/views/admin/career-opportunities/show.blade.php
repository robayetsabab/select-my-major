@extends('layouts.app')

@section('title', 'Career Opportunity Details')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Career Opportunity Details</h2>

        <div>
            <a href="{{ route('admin.career-opportunities.edit', $careerOpportunity) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.career-opportunities.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Career Opportunity Information</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="25%">ID</th>
                    <td>{{ $careerOpportunity->id }}</td>
                </tr>

                <tr>
                    <th>Job Title</th>
                    <td>{{ $careerOpportunity->job_title }}</td>
                </tr>

                <tr>
                    <th>Company</th>
                    <td>{{ $careerOpportunity->company ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Major</th>
                    <td>{{ $careerOpportunity->subfield->major->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $careerOpportunity->subfield->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $careerOpportunity->description ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Required Skills</th>
                    <td>{{ $careerOpportunity->required_skills ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Job Type</th>
                    <td>{{ $careerOpportunity->job_type ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Experience Level</th>
                    <td>{{ $careerOpportunity->experience_level ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Salary Range</th>
                    <td>{{ $careerOpportunity->salary_range ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Location</th>
                    <td>{{ $careerOpportunity->location ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Application URL</th>
                    <td>
                        @if($careerOpportunity->application_url)
                            <a href="{{ $careerOpportunity->application_url }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                Visit Application
                            </a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($careerOpportunity->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $careerOpportunity->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $careerOpportunity->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                </tr>

            </table>

        </div>
    </div>

</div>
@endsection
