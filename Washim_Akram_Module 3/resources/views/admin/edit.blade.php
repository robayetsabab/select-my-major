@extends('layouts.app')

@section('title', 'Edit Major')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h2>Edit Major</h2>

        <a href="{{ route('admin.majors.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card shadow-sm">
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

            <form action="{{ route('admin.majors.update', $major) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Major Name *</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name', $major->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug"
                           class="form-control"
                           value="{{ old('slug', $major->slug) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="3">{{ old('description', $major->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Overview</label>
                    <textarea name="overview" class="form-control"
                              rows="3">{{ old('overview', $major->overview) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reasons to Choose</label>
                    <textarea name="reasons" class="form-control"
                              rows="3">{{ old('reasons', $major->reasons) }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input"
                           {{ old('is_active', $major->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Active Major</label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Major
                </button>

            </form>
        </div>
    </div>
</div>
@endsection
