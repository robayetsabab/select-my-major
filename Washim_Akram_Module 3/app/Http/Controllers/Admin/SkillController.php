<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\Subfield;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    public function index(Request $request)
    {
        $query = Skill::with('subfield.major');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $skills = $query->latest()->paginate(10)->withQueryString();
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.skills.index', compact('skills', 'subfields'));
    }

    public function create()
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.skills.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:skills,slug',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = !empty($validated['slug'])
            ? $validated['slug']
            : Str::slug($validated['name']);

        $validated['is_active'] = $request->boolean('is_active');

        Skill::create($validated);

        return redirect()->route('admin.skills.index')
            ->with('success', 'Skill created successfully.');
    }

    public function show(Skill $skill)
    {
        $skill->load('subfield.major');

        return view('admin.skills.show', compact('skill'));
    }

    public function edit(Skill $skill)
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.skills.edit', compact('skill', 'subfields'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('skills', 'slug')->ignore($skill->id),
            ],
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = !empty($validated['slug'])
            ? $validated['slug']
            : Str::slug($validated['name']);

        $validated['is_active'] = $request->boolean('is_active');

        $skill->update($validated);

        return redirect()->route('admin.skills.index')
            ->with('success', 'Skill updated successfully.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return redirect()->route('admin.skills.index')
            ->with('success', 'Skill deleted successfully.');
    }
}
