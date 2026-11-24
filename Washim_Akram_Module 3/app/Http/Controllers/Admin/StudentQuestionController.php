<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentQuestion;
use App\Models\Subfield;
use Illuminate\Http\Request;

class StudentQuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentQuestion::with(['user', 'subfield']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('question', 'like', "%{$search}%");
            });
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('answered')) {
            $query->where('is_answered', $request->answered);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $studentQuestions = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $subfields = Subfield::orderBy('name')->get();

        return view('admin.student-questions.index', compact(
            'studentQuestions',
            'subfields'
        ));
    }

    public function create()
    {
        $subfields = Subfield::orderBy('name')->get();

        return view('admin.student-questions.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'subfield_id' => ['nullable', 'exists:subfields,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'question' => ['required', 'string'],
            'answer' => ['nullable', 'string'],
            'is_answered' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_answered'] = $request->boolean('is_answered');
        $validated['is_active'] = $request->boolean('is_active');

        StudentQuestion::create($validated);

        return redirect()
            ->route('admin.student-questions.index')
            ->with('success', 'Student question created successfully.');
    }

    public function show(StudentQuestion $studentQuestion)
    {
        $studentQuestion->load(['user', 'subfield']);

        return view('admin.student-questions.show', compact('studentQuestion'));
    }

    public function edit(StudentQuestion $studentQuestion)
    {
        $subfields = Subfield::orderBy('name')->get();

        return view('admin.student-questions.edit', compact(
            'studentQuestion',
            'subfields'
        ));
    }

    public function update(Request $request, StudentQuestion $studentQuestion)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'subfield_id' => ['nullable', 'exists:subfields,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'question' => ['required', 'string'],
            'answer' => ['nullable', 'string'],
            'is_answered' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_answered'] = $request->boolean('is_answered');
        $validated['is_active'] = $request->boolean('is_active');

        $studentQuestion->update($validated);

        return redirect()
            ->route('admin.student-questions.index')
            ->with('success', 'Student question updated successfully.');
    }

    public function destroy(StudentQuestion $studentQuestion)
    {
        $studentQuestion->delete();

        return redirect()
            ->route('admin.student-questions.index')
            ->with('success', 'Student question deleted successfully.');
    }
}
