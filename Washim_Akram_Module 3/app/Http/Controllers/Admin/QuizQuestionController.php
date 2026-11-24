<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizQuestion;
use App\Models\Subfield;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuizQuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = QuizQuestion::with('subfield');

       if ($request->filled('search')) {
    $search = $request->search;

    $query->where(function ($searchQuery) use ($search) {
        $searchQuery->where('question', 'like', "%{$search}%")
            ->orWhere('option_a', 'like', "%{$search}%")
            ->orWhere('option_b', 'like', "%{$search}%")
            ->orWhere('option_c', 'like', "%{$search}%")
            ->orWhere('option_d', 'like', "%{$search}%");
    });
}

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $quizQuestions = $query->latest()->paginate(10)->withQueryString();

        $subfields = Subfield::orderBy('name')->get();

        return view('admin.quiz-questions.index', compact(
            'quizQuestions',
            'subfields'
        ));
    }

    public function create()
    {
        $subfields = Subfield::orderBy('name')->get();

        return view('admin.quiz-questions.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfield_id' => ['nullable', 'exists:subfields,id'],
            'question' => ['required', 'string'],
            'option_a' => ['required', 'string', 'max:255'],
            'option_b' => ['required', 'string', 'max:255'],
            'option_c' => ['required', 'string', 'max:255'],
            'option_d' => ['required', 'string', 'max:255'],
            'correct_answer' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            'explanation' => ['nullable', 'string'],
            'difficulty' => ['nullable', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        QuizQuestion::create($validated);

        return redirect()
            ->route('admin.quiz-questions.index')
            ->with('success', 'Quiz question created successfully.');
    }

    public function show(QuizQuestion $quizQuestion)
    {
        $quizQuestion->load('subfield');

        return view('admin.quiz-questions.show', compact('quizQuestion'));
    }

    public function edit(QuizQuestion $quizQuestion)
    {
        $subfields = Subfield::orderBy('name')->get();

        return view('admin.quiz-questions.edit', compact(
            'quizQuestion',
            'subfields'
        ));
    }

    public function update(Request $request, QuizQuestion $quizQuestion)
    {
        $validated = $request->validate([
            'subfield_id' => ['nullable', 'exists:subfields,id'],
            'question' => ['required', 'string'],
            'option_a' => ['required', 'string', 'max:255'],
            'option_b' => ['required', 'string', 'max:255'],
            'option_c' => ['required', 'string', 'max:255'],
            'option_d' => ['required', 'string', 'max:255'],
            'correct_answer' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            'explanation' => ['nullable', 'string'],
            'difficulty' => ['nullable', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $quizQuestion->update($validated);

        return redirect()
            ->route('admin.quiz-questions.index')
            ->with('success', 'Quiz question updated successfully.');
    }

    public function destroy(QuizQuestion $quizQuestion)
    {
        $quizQuestion->delete();

        return redirect()
            ->route('admin.quiz-questions.index')
            ->with('success', 'Quiz question deleted successfully.');
    }
}
