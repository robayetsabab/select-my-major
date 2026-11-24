@extends('layouts.app')

@section('title', 'Add New Subfield')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add New Subfield</h2>

        <a href="{{ route('admin.subfields.index') }}"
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

            <form method="POST" action="{{ route('admin.subfields.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Select Major *</label>
                    <select name="major_id" class="form-select" required>
                        <option value="">Choose a Major</option>

                        @foreach($majors as $major)
                            <option value="{{ $major->id }}"
                                {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                {{ $major->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subfield Name *</label>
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
                        Active Subfield
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Subfield
                </button>

            </form>
        </div>
    </div>

</div>
@endsection
