@extends('layouts.app')

@section('title', 'Edit Job Market Data')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Job Market Data</h2>

        <a href="{{ route('admin.job-market-data.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.job-market-data.update', $jobMarketData->id) }}">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Subfield</label>

                    <select name="subfield_id" class="form-select" required>
                        <option value="">Select Subfield</option>

                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id', $jobMarketData->subfield_id) == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }} ({{ $subfield->major->name }})
                            </option>
                        @endforeach
                    </select>

                    @error('subfield_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Industry</label>
                    <input type="text" name="industry" class="form-control"
                           value="{{ old('industry', $jobMarketData->industry) }}" required>
                    @error('industry')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Job Role</label>
                    <input type="text" name="job_role" class="form-control"
                           value="{{ old('job_role', $jobMarketData->job_role) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Demand Level</label>
                    <select name="demand_level" class="form-select">
                        <option value="">Select Demand Level</option>

                        @foreach(['High', 'Medium', 'Low'] as $level)
                            <option value="{{ $level }}"
                                {{ old('demand_level', $jobMarketData->demand_level) == $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Average Salary</label>
                    <input type="text" name="average_salary" class="form-control"
                           value="{{ old('average_salary', $jobMarketData->average_salary) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Experience Level</label>
                    <input type="text" name="experience_level" class="form-control"
                           value="{{ old('experience_level', $jobMarketData->experience_level) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control"
                           value="{{ old('location', $jobMarketData->location) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Data Year</label>
                    <input type="text" name="data_year" class="form-control"
                           value="{{ old('data_year', $jobMarketData->data_year) }}">
                    @error('data_year')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="4">{{ old('description', $jobMarketData->description) }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input" id="is_active"
                           {{ old('is_active', $jobMarketData->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Job Market Data
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
