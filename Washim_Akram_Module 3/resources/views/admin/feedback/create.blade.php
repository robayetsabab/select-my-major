@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add Feedback</h2>

        <a href="{{ route('admin.feedback.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.feedback.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Student User ID (Optional)</label>
                    <input type="number" name="user_id"
                           class="form-control"
                           value="{{ old('user_id') }}">
                    @error('user_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email') }}">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject"
                           class="form-control"
                           value="{{ old('subject') }}" required>
                    @error('subject')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Feedback Message</label>
                    <textarea name="message" rows="5"
                              class="form-control"
                              required>{{ old('message') }}</textarea>
                    @error('message')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Admin Response (Optional)</label>
                    <textarea name="admin_response" rows="4"
                              class="form-control">{{ old('admin_response') }}</textarea>
                    @error('admin_response')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="is_reviewed"
                           value="1"
                           class="form-check-input"
                           id="is_reviewed"
                           {{ old('is_reviewed') ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_reviewed">
                        Reviewed
                    </label>
                </div>

                <div class="form-check mb-4">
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
                    Save Feedback
                </button>

                <a href="{{ route('admin.feedback.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
