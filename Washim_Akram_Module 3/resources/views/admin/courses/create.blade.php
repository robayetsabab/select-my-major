@extends('layouts.app')

@section('title', 'Add New Course')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add New Course</h2>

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

            <form method="POST" action="{{ route('admin.courses.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Select Subfield *</label>

                    <select name="subfield_id" class="form-select" required>
                        <option value="">Choose a Subfield</option>

                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id') == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }} ({{ $subfield->major->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Provider</label>
                    <input type="text" name="provider" class="form-control"
                           value="{{ old('provider') }}"
                           placeholder="Example: Coursera">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" name="duration" class="form-control"
                           value="{{ old('duration') }}"
                           placeholder="Example: 4 Weeks">
                </div>

                <div class="mb-3">
                    <label class="form-label">Price *</label>
                    <input type="number" name="price" class="form-control"
                           value="{{ old('price', 0) }}"
                           min="0" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course URL</label>
                    <input type="url" name="course_url" class="form-control"
                           value="{{ old('course_url') }}"
                           placeholder="https://example.com/course">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input" id="is_active"
                           {{ old('is_active', true) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active Course
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Course
                </button>

            </form>
        </div>
    </div>

</div>
@endsection
