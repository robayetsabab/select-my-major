@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Senior Experience</h2>
        <a href="{{ route('admin.senior-experiences.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.senior-experiences.update', $seniorExperience) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Senior Name *</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $seniorExperience->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $seniorExperience->email) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Designation</label>
                        <input type="text" name="designation" class="form-control"
                               value="{{ old('designation', $seniorExperience->designation) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Company</label>
                        <input type="text" name="company" class="form-control"
                               value="{{ old('company', $seniorExperience->company) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Experience Level</label>
                        <select name="experience_level" class="form-select">
                            <option value="">Select Experience Level</option>
                            @foreach(['Entry Level', 'Mid Level', 'Senior Level', 'Expert'] as $level)
                                <option value="{{ $level }}"
                                    @selected(old('experience_level', $seniorExperience->experience_level) === $level)>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Subfield</label>
                        <select name="subfield_id" class="form-select">
                            <option value="">Select Subfield</option>
                            @foreach($subfields as $subfield)
                                <option value="{{ $subfield->id }}"
                                    @selected(old('subfield_id', $seniorExperience->subfield_id) == $subfield->id)>
                                    {{ $subfield->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Experience Title *</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $seniorExperience->title) }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-control" rows="5"
                                  required>{{ old('description', $seniorExperience->description) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Advice for Students</label>
                        <textarea name="advice" class="form-control" rows="4">{{ old('advice', $seniorExperience->advice) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check">
                            <input type="checkbox" name="is_approved" value="1"
                                   class="form-check-input" id="is_approved"
                                   @checked(old('is_approved', $seniorExperience->is_approved))>
                            <label class="form-check-label" for="is_approved">
                                Approved
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1"
                                   class="form-check-input" id="is_active"
                                   @checked(old('is_active', $seniorExperience->is_active))>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        Update Experience
                    </button>
                    <a href="{{ route('admin.senior-experiences.index') }}"
                       class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
