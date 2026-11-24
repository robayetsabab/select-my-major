@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Course</h2>

        <a href="{{ route('admin.courses.index') }}"
           class="btn btn-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.courses.update', $course) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Select Subfield *</label>

                    <select name="subfield_id" class="form-select" required>
                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id', $course->subfield_id) == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }} ({{ $subfield->major->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $course->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Provider</label>
                    <input type="text" name="provider" class="form-control"
                           value="{{ old('provider', $course->provider) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="4">{{ old('description', $course->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" name="duration" class="form-control"
                           value="{{ old('duration', $course->duration) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Price *</label>
                    <input type="number" name="price" class="form-control"
                           value="{{ old('price', $course->price) }}"
                           min="0" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course URL</label>
                    <input type="url" name="course_url" class="form-control"
                           value="{{ old('course_url', $course->course_url) }}">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input" id="is_active"
                           {{ old('is_active', $course->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active Course
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Course
                </button>

            </form>
        </div>
    </div>

</div>
@endsection
