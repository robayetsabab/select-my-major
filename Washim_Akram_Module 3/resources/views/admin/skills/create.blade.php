@extends('layouts.app')

@section('title', 'Add New Skill')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add New Skill</h2>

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

            <form method="POST" action="{{ route('admin.skills.store') }}">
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
                    <label class="form-label">Skill Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control"
                           value="{{ old('slug') }}"
                           placeholder="Leave blank to generate automatically">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input" id="is_active"
                           {{ old('is_active', true) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active Skill
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Skill
                </button>

            </form>
        </div>
    </div>

</div>
@endsection
