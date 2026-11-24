<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Subfield;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Certification::with('subfield.major');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $certifications = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $subfields = Subfield::with('major')
            ->orderBy('name')
            ->get();

        return view('admin.certifications.index', compact(
            'certifications',
            'subfields'
        ));
    }

    public function create()
    {
        $subfields = Subfield::with('major')
            ->orderBy('name')
            ->get();

        return view('admin.certifications.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'name' => 'required|string|max:255',
            'provider' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'level' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'certification_url' => 'nullable|url|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Certification::create($validated);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Certification created successfully.');
    }

    public function show(Certification $certification)
    {
        $certification->load('subfield.major');

        return view('admin.certifications.show', compact('certification'));
    }

    public function edit(Certification $certification)
    {
        $subfields = Subfield::with('major')
            ->orderBy('name')
            ->get();

        return view('admin.certifications.edit', compact(
            'certification',
            'subfields'
        ));
    }

    public function update(Request $request, Certification $certification)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'name' => 'required|string|max:255',
            'provider' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'level' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'certification_url' => 'nullable|url|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $certification->update($validated);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Certification updated successfully.');
    }

    public function destroy(Certification $certification)
    {
        $certification->delete();

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Certification deleted successfully.');
    }
}
