<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Roadmap;
use App\Models\Subfield;
use Illuminate\Http\Request;

class RoadmapController extends Controller
{
    public function index(Request $request)
    {
        $query = Roadmap::with('subfield.major');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $roadmaps = $query->orderBy('sequence')
            ->paginate(10)
            ->withQueryString();

        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.roadmaps.index', compact('roadmaps', 'subfields'));
    }

    public function create()
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.roadmaps.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sequence' => 'required|integer|min:1',
            'duration' => 'nullable|string|max:255',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Roadmap::create($validated);

        return redirect()->route('admin.roadmaps.index')
            ->with('success', 'Roadmap created successfully.');
    }

    public function show(Roadmap $roadmap)
    {
        $roadmap->load('subfield.major');

        return view('admin.roadmaps.show', compact('roadmap'));
    }

    public function edit(Roadmap $roadmap)
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.roadmaps.edit', compact('roadmap', 'subfields'));
    }

    public function update(Request $request, Roadmap $roadmap)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sequence' => 'required|integer|min:1',
            'duration' => 'nullable|string|max:255',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $roadmap->update($validated);

        return redirect()->route('admin.roadmaps.index')
            ->with('success', 'Roadmap updated successfully.');
    }

    public function destroy(Roadmap $roadmap)
    {
        $roadmap->delete();

        return redirect()->route('admin.roadmaps.index')
            ->with('success', 'Roadmap deleted successfully.');
    }
}
