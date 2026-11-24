@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Career Story</h2>

        <a href="{{ route('admin.career-stories.index') }}"
           class="btn btn-secondary">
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

            <form action="{{ route('admin.career-stories.update', $careerStory->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Story Title *</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $careerStory->title) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Author Name</label>
                    <input type="text"
                           name="author_name"
                           class="form-control"
                           value="{{ old('author_name', $careerStory->author_name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Subfield</label>
                    <select name="subfield_id" class="form-select">
                        <option value="">Select Subfield</option>

                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id', $careerStory->subfield_id) == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }}
                                ({{ $subfield->major?->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Career Role</label>
                    <input type="text"
                           name="career_role"
                           class="form-control"
                           value="{{ old('career_role', $careerStory->career_role) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Company</label>
                    <input type="text"
                           name="company"
                           class="form-control"
                           value="{{ old('company', $careerStory->company) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Experience Level</label>
                    <input type="text"
                           name="experience_level"
                           class="form-control"
                           value="{{ old('experience_level', $careerStory->experience_level) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Career Story *</label>
                    <textarea name="story"
                              class="form-control"
                              rows="6"
                              required>{{ old('story', $careerStory->story) }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="is_approved"
                           value="1"
                           class="form-check-input"
                           id="is_approved"
                           {{ old('is_approved', $careerStory->is_approved) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_approved">
                        Approved
                    </label>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           class="form-check-input"
                           id="is_active"
                           {{ old('is_active', $careerStory->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Career Story
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
