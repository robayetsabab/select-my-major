@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Student Question</h2>

        <a href="{{ route('admin.student-questions.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.student-questions.update', $studentQuestion->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Student User ID (Optional)</label>

                    <input type="number"
                           name="user_id"
                           class="form-control"
                           value="{{ old('user_id', $studentQuestion->user_id) }}">

                    @error('user_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Student Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $studentQuestion->name) }}"
                           required>

                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $studentQuestion->email) }}">

                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Subfield</label>

                    <select name="subfield_id" class="form-select">
                        <option value="">Select Subfield (Optional)</option>

                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id', $studentQuestion->subfield_id) == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('subfield_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>

                    <input type="text"
                           name="subject"
                           class="form-control"
                           value="{{ old('subject', $studentQuestion->subject) }}"
                           required>

                    @error('subject')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Question</label>

                    <textarea name="question"
                              class="form-control"
                              rows="4"
                              required>{{ old('question', $studentQuestion->question) }}</textarea>

                    @error('question')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Answer</label>

                    <textarea name="answer"
                              class="form-control"
                              rows="4">{{ old('answer', $studentQuestion->answer) }}</textarea>

                    @error('answer')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="is_answered"
                           value="1"
                           class="form-check-input"
                           id="is_answered"
                           {{ old('is_answered', $studentQuestion->is_answered) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_answered">
                        Answered
                    </label>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           class="form-check-input"
                           id="is_active"
                           {{ old('is_active', $studentQuestion->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Student Question
                </button>

                <a href="{{ route('admin.student-questions.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
