@extends('layouts.app')

@section('title', 'Edit Career Opportunity')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Career Opportunity</h2>
        <a href="{{ route('admin.career-opportunities.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.career-opportunities.update', $careerOpportunity) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Subfield *</label>
                        <select name="subfield_id" class="form-select" required>
                            <option value="">Select Subfield</option>
                            @foreach($subfields as $subfield)
                                <option value="{{ $subfield->id }}"
                                    {{ old('subfield_id', $careerOpportunity->subfield_id) == $subfield->id ? 'selected' : '' }}>
                                    {{ $subfield->name }} ({{ $subfield->major->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('subfield_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Job Title *</label>
                        <input type="text" name="job_title" class="form-control"
                               value="{{ old('job_title', $careerOpportunity->job_title) }}" required>
                        @error('job_title')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Company</label>
                        <input type="text" name="company" class="form-control"
                               value="{{ old('company', $careerOpportunity->company) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Job Type</label>
                        <select name="job_type" class="form-select">
                            <option value="">Select Job Type</option>
                            @foreach(['Full-time', 'Part-time', 'Internship', 'Remote', 'Contract'] as $type)
                                <option value="{{ $type }}"
                                    {{ old('job_type', $careerOpportunity->job_type) == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Experience Level</label>
                        <select name="experience_level" class="form-select">
                            <option value="">Select Experience Level</option>
                            @foreach(['Entry Level', 'Junior', 'Mid Level', 'Senior', 'Experienced'] as $level)
                                <option value="{{ $level }}"
                                    {{ old('experience_level', $careerOpportunity->experience_level) == $level ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Salary Range</label>
                        <input type="text" name="salary_range" class="form-control"
                               value="{{ old('salary_range', $careerOpportunity->salary_range) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location', $careerOpportunity->location) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Application URL</label>
                        <input type="url" name="application_url" class="form-control"
                               value="{{ old('application_url', $careerOpportunity->application_url) }}">
                        @error('application_url')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $careerOpportunity->description) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Required Skills</label>
                        <textarea name="required_skills" class="form-control" rows="3">{{ old('required_skills', $careerOpportunity->required_skills) }}</textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1"
                                   class="form-check-input" id="is_active"
                                   {{ old('is_active', $careerOpportunity->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            Update Career Opportunity
                        </button>
                        <a href="{{ route('admin.career-opportunities.index') }}"
                           class="btn btn-secondary">Cancel</a>
                    </div>

                </div>
            </form>

        </div>
    </div>

</div>
@endsection
