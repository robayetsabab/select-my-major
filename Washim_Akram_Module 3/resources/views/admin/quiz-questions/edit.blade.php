@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Quiz Question</h2>

        <a href="{{ route('admin.quiz-questions.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.quiz-questions.update', $quizQuestion->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Subfield</label>

                    <select name="subfield_id" class="form-select">
                        <option value="">Select Subfield (Optional)</option>

                        @foreach($subfields as $subfield)
                            <option value="{{ $subfield->id }}"
                                {{ old('subfield_id', $quizQuestion->subfield_id) == $subfield->id ? 'selected' : '' }}>
                                {{ $subfield->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('subfield_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Question</label>

                    <textarea name="question"
                              class="form-control"
                              rows="3"
                              required>{{ old('question', $quizQuestion->question) }}</textarea>

                    @error('question')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Option A</label>
                        <input type="text"
                               name="option_a"
                               class="form-control"
                               value="{{ old('option_a', $quizQuestion->option_a) }}"
                               required>

                        @error('option_a')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Option B</label>
                        <input type="text"
                               name="option_b"
                               class="form-control"
                               value="{{ old('option_b', $quizQuestion->option_b) }}"
                               required>

                        @error('option_b')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Option C</label>
                        <input type="text"
                               name="option_c"
                               class="form-control"
                               value="{{ old('option_c', $quizQuestion->option_c) }}"
                               required>

                        @error('option_c')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Option D</label>
                        <input type="text"
                               name="option_d"
                               class="form-control"
                               value="{{ old('option_d', $quizQuestion->option_d) }}"
                               required>

                        @error('option_d')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Correct Answer</label>

                    <select name="correct_answer" class="form-select" required>
                        <option value="">Select Correct Answer</option>

                        <option value="A" {{ old('correct_answer', $quizQuestion->correct_answer) == 'A' ? 'selected' : '' }}>Option A</option>
                        <option value="B" {{ old('correct_answer', $quizQuestion->correct_answer) == 'B' ? 'selected' : '' }}>Option B</option>
                        <option value="C" {{ old('correct_answer', $quizQuestion->correct_answer) == 'C' ? 'selected' : '' }}>Option C</option>
                        <option value="D" {{ old('correct_answer', $quizQuestion->correct_answer) == 'D' ? 'selected' : '' }}>Option D</option>
                    </select>

                    @error('correct_answer')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Explanation (Optional)</label>

                    <textarea name="explanation"
                              class="form-control"
                              rows="3">{{ old('explanation', $quizQuestion->explanation) }}</textarea>

                    @error('explanation')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Difficulty</label>

                    <select name="difficulty" class="form-select">
                        <option value="">Select Difficulty</option>

                        <option value="Easy" {{ old('difficulty', $quizQuestion->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
                        <option value="Medium" {{ old('difficulty', $quizQuestion->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="Hard" {{ old('difficulty', $quizQuestion->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
                    </select>

                    @error('difficulty')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           class="form-check-input"
                           id="is_active"
                           {{ old('is_active', $quizQuestion->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Quiz Question
                </button>

                <a href="{{ route('admin.quiz-questions.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
