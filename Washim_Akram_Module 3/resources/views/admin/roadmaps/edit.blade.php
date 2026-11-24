@extends('layouts.app')

@section('title', 'Edit Roadmap')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Roadmap</h2>

        <a href="{{ route('admin.roadmaps.index') }}"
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
                  action="{{ route('admin.roadmaps.update', $roadmap) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Select Subfield *</label>

                    <select name="subfield_id" class="form-select" required>
                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id', $roadmap->subfield_id) == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }} ({{ $subfield->major->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Roadmap Title *</label>
                    <input type="text" name="title" class="form-control"
                           value="{{ old('title', $roadmap->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="4">{{ old('description', $roadmap->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sequence *</label>
                    <input type="number" name="sequence" class="form-control"
                           value="{{ old('sequence', $roadmap->sequence) }}"
                           min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" name="duration" class="form-control"
                           value="{{ old('duration', $roadmap->duration) }}">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input" id="is_active"
                           {{ old('is_active', $roadmap->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active Roadmap
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Roadmap
                </button>

            </form>
        </div>
    </div>

</div>
@endsection
