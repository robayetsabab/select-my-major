<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerStory;
use App\Models\Subfield;
use Illuminate\Http\Request;

class CareerStoryController extends Controller
{
    public function index(Request $request)
    {
        $query = CareerStory::with(['user', 'subfield.major']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author_name', 'like', "%{$search}%")
                    ->orWhere('career_role', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%");
            });
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('approval')) {
            $query->where('is_approved', $request->approval);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $careerStories = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.career-stories.index', compact(
            'careerStories',
            'subfields'
        ));
    }

    public function create()
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.career-stories.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfield_id' => 'nullable|exists:subfields,id',
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|string|max:255',
            'story' => 'required|string',
            'career_role' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|max:255',
            'is_approved' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_approved'] = $request->boolean('is_approved');
        $validated['is_active'] = $request->boolean('is_active');

        CareerStory::create($validated);

        return redirect()
            ->route('admin.career-stories.index')
            ->with('success', 'Career story created successfully.');
    }

    public function show(CareerStory $careerStory)
    {
        $careerStory->load(['user', 'subfield.major']);

        return view('admin.career-stories.show', compact(
            'careerStory'
        ));
    }

    public function edit(CareerStory $careerStory)
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.career-stories.edit', compact(
            'careerStory',
            'subfields'
        ));
    }

    public function update(Request $request, CareerStory $careerStory)
    {
        $validated = $request->validate([
            'subfield_id' => 'nullable|exists:subfields,id',
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|string|max:255',
            'story' => 'required|string',
            'career_role' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|max:255',
            'is_approved' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_approved'] = $request->boolean('is_approved');
        $validated['is_active'] = $request->boolean('is_active');

        $careerStory->update($validated);

        return redirect()
            ->route('admin.career-stories.index')
            ->with('success', 'Career story updated successfully.');
    }

    public function destroy(CareerStory $careerStory)
    {
        $careerStory->delete();

        return redirect()
            ->route('admin.career-stories.index')
            ->with('success', 'Career story deleted successfully.');
    }
}
