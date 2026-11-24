<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Subfield;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubfieldController extends Controller
{
    public function index(Request $request)
    {
        $query = Subfield::with('major');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('major_id')) {
            $query->where('major_id', $request->major_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $subfields = $query->latest()->paginate(10)->withQueryString();
        $majors = Major::orderBy('name')->get();

        return view('admin.subfields.index', compact('subfields', 'majors'));
    }

    public function create()
    {
        $majors = Major::orderBy('name')->get();

        return view('admin.subfields.create', compact('majors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'major_id' => 'required|exists:majors,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:subfields,slug',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = !empty($validated['slug'])
            ? $validated['slug']
            : Str::slug($validated['name']);

        $validated['is_active'] = $request->boolean('is_active');

        Subfield::create($validated);

        return redirect()->route('admin.subfields.index')
            ->with('success', 'Subfield created successfully.');
    }

    public function show(Subfield $subfield)
    {
        $subfield->load('major');

        return view('admin.subfields.show', compact('subfield'));
    }

    public function edit(Subfield $subfield)
    {
        $majors = Major::orderBy('name')->get();

        return view('admin.subfields.edit', compact('subfield', 'majors'));
    }

    public function update(Request $request, Subfield $subfield)
    {
        $validated = $request->validate([
            'major_id' => 'required|exists:majors,id',
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('subfields', 'slug')->ignore($subfield->id),
            ],
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = !empty($validated['slug'])
            ? $validated['slug']
            : Str::slug($validated['name']);

        $validated['is_active'] = $request->boolean('is_active');

        $subfield->update($validated);

        return redirect()->route('admin.subfields.index')
            ->with('success', 'Subfield updated successfully.');
    }

    public function destroy(Subfield $subfield)
    {
        $subfield->delete();

        return redirect()->route('admin.subfields.index')
            ->with('success', 'Subfield deleted successfully.');
    }
}
