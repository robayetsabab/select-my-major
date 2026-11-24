@extends('layouts.app')

@section('title', 'Edit Skill')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Skill</h2>

        <a href="{{ route('admin.skills.index') }}"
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
                  action="{{ route('admin.skills.update', $skill) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Select Subfield *</label>

                    <select name="subfield_id" class="form-select" required>
                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id', $skill->subfield_id) == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }} ({{ $subfield->major->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Skill Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $skill->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control"
                           value="{{ old('slug', $skill->slug) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="4">{{ old('description', $skill->description) }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input" id="is_active"
                           {{ old('is_active', $skill->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active Skill
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Skill
                </button>

            </form>
        </div>
    </div>

</div>
@endsection
