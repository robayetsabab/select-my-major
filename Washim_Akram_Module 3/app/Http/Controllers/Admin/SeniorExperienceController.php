<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeniorExperience;
use App\Models\Subfield;
use Illuminate\Http\Request;

class SeniorExperienceController extends Controller
{
    public function index(Request $request)
    {
        $query = SeniorExperience::with('subfield');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%");
            });
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('approval')) {
            if ($request->approval === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->approval === 'pending') {
                $query->where('is_approved', false);
            }
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $experiences = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $subfields = Subfield::orderBy('name')->get();

        return view('admin.senior-experiences.index', compact(
            'experiences',
            'subfields'
        ));
    }

    public function create()
    {
        $subfields = Subfield::orderBy('name')->get();

        return view('admin.senior-experiences.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'subfield_id' => ['nullable', 'exists:subfields,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'experience_level' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'advice' => ['nullable', 'string'],
            'is_approved' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_approved'] = $request->boolean('is_approved');
        $validated['is_active'] = $request->boolean('is_active');

        SeniorExperience::create($validated);

        return redirect()
            ->route('admin.senior-experiences.index')
            ->with('success', 'Senior experience created successfully.');
    }

    public function show(SeniorExperience $seniorExperience)
    {
        $seniorExperience->load('subfield', 'user');

        return view('admin.senior-experiences.show', compact('seniorExperience'));
    }

    public function edit(SeniorExperience $seniorExperience)
    {
        $subfields = Subfield::orderBy('name')->get();

        return view('admin.senior-experiences.edit', compact(
            'seniorExperience',
            'subfields'
        ));
    }

    public function update(Request $request, SeniorExperience $seniorExperience)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'subfield_id' => ['nullable', 'exists:subfields,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'experience_level' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'advice' => ['nullable', 'string'],
            'is_approved' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_approved'] = $request->boolean('is_approved');
        $validated['is_active'] = $request->boolean('is_active');

        $seniorExperience->update($validated);

        return redirect()
            ->route('admin.senior-experiences.index')
            ->with('success', 'Senior experience updated successfully.');
    }

    public function destroy(SeniorExperience $seniorExperience)
    {
        $seniorExperience->delete();

        return redirect()
            ->route('admin.senior-experiences.index')
            ->with('success', 'Senior experience deleted successfully.');
    }
}
