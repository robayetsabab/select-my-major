@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Quiz Questions Management</h2>

        <a href="{{ route('admin.quiz-questions.create') }}"
           class="btn btn-primary">
            Add Quiz Question
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.quiz-questions.index') }}">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search quiz question or options..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Subfield</label>
                        <select name="subfield_id" class="form-select">
                            <option value="">All Subfields</option>

                            @foreach($subfields as $subfield)
                                <option value="{{ $subfield->id }}"
                                    {{ request('subfield_id') == $subfield->id ? 'selected' : '' }}>
                                    {{ $subfield->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Difficulty</label>
                        <select name="difficulty" class="form-select">
                            <option value="">All</option>
                            <option value="Easy" {{ request('difficulty') === 'Easy' ? 'selected' : '' }}>
                                Easy
                            </option>
                            <option value="Medium" {{ request('difficulty') === 'Medium' ? 'selected' : '' }}>
                                Medium
                            </option>
                            <option value="Hard" {{ request('difficulty') === 'Hard' ? 'selected' : '' }}>
                                Hard
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
                            Filter
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Subfield</th>
                        <th>Difficulty</th>
                        <th>Correct Answer</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($quizQuestions as $quizQuestion)
                        <tr>
                            <td>{{ $quizQuestion->id }}</td>

                            <td>{{ Str::limit($quizQuestion->question, 80) }}</td>

                            <td>{{ $quizQuestion->subfield?->name ?? 'N/A' }}</td>

                            <td>{{ $quizQuestion->difficulty ?? 'N/A' }}</td>

                            <td>{{ $quizQuestion->correct_answer }}</td>

                            <td>
                                @if($quizQuestion->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.quiz-questions.show', $quizQuestion->id) }}"
                                   class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.quiz-questions.edit', $quizQuestion->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.quiz-questions.destroy', $quizQuestion->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this question?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No quiz questions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{ $quizQuestions->links() }}

        </div>
    </div>

</div>
@endsection
