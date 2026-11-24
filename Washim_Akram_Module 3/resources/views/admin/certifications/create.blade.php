@extends('layouts.app')

@section('title', 'Add Certification')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add Certification</h2>

        <a href="{{ route('admin.certifications.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.certifications.store') }}">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Subfield</label>

                    <select name="subfield_id" class="form-select" required>
                        <option value="">Select Subfield</option>

                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id') == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }} - {{ $subfield->major->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('subfield_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Certification Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           required>

                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Provider</label>

                    <input type="text"
                           name="provider"
                           class="form-control"
                           value="{{ old('provider') }}"
                           placeholder="Example: Cisco, Google, CompTIA">

                    @error('provider')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Certification Level</label>

                    <input type="text"
                           name="level"
                           class="form-control"
                           value="{{ old('level') }}"
                           placeholder="Example: Beginner, Intermediate, Advanced">

                    @error('level')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>

                    <input type="number"
                           name="price"
                           class="form-control"
                           value="{{ old('price', 0) }}"
                           min="0"
                           step="0.01"
                           required>

                    @error('price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Certification URL</label>

                    <input type="url"
                           name="certification_url"
                           class="form-control"
                           value="{{ old('certification_url') }}"
                           placeholder="https://example.com">

                    @error('certification_url')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           class="form-check-input"
                           id="is_active"
                           {{ old('is_active', '1') ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Certification
                </button>

            </form>

        </div>
    </div>

</div>
@endsection