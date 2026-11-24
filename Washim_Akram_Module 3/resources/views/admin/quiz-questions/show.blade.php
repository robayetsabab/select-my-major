@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Quiz Question Details</h2>

        <div>
            <a href="{{ route('admin.quiz-questions.edit', $quizQuestion->id) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.quiz-questions.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="200">ID</th>
                    <td>{{ $quizQuestion->id }}</td>
                </tr>

                <tr>
                    <th>Question</th>
                    <td>{{ $quizQuestion->question }}</td>
                </tr>

                <tr>
                    <th>Subfield</th>
                    <td>{{ $quizQuestion->subfield?->name ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Option A</th>
                    <td>{{ $quizQuestion->option_a }}</td>
                </tr>

                <tr>
                    <th>Option B</th>
                    <td>{{ $quizQuestion->option_b }}</td>
                </tr>

                <tr>
                    <th>Option C</th>
                    <td>{{ $quizQuestion->option_c }}</td>
                </tr>

                <tr>
                    <th>Option D</th>
                    <td>{{ $quizQuestion->option_d }}</td>
                </tr>

                <tr>
                    <th>Correct Answer</th>
                    <td>{{ $quizQuestion->correct_answer }}</td>
                </tr>

                <tr>
                    <th>Explanation</th>
                    <td>{{ $quizQuestion->explanation ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Difficulty</th>
                    <td>{{ $quizQuestion->difficulty ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($quizQuestion->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $quizQuestion->created_at->format('d M Y, h:i A') }}</td>
                </tr>

            </table>

        </div>
    </div>

</div>
@endsection
