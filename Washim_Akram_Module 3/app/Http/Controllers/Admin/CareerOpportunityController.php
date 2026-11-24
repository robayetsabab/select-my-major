<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerOpportunity;
use App\Models\Subfield;
use Illuminate\Http\Request;

class CareerOpportunityController extends Controller
{
    public function index(Request $request)
    {
        $query = CareerOpportunity::with('subfield.major');

        if ($request->filled('search')) {
            $query->where('job_title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $careerOpportunities = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $subfields = Subfield::with('major')
            ->orderBy('name')
            ->get();

        return view('admin.career-opportunities.index', compact(
            'careerOpportunities',
            'subfields'
        ));
    }

    public function create()
    {
        $subfields = Subfield::with('major')
            ->orderBy('name')
            ->get();

        return view('admin.career-opportunities.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'job_title' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'required_skills' => 'nullable|string',
            'job_type' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'application_url' => 'nullable|url|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        CareerOpportunity::create($validated);

        return redirect()->route('admin.career-opportunities.index')
            ->with('success', 'Career opportunity created successfully.');
    }

    public function show(CareerOpportunity $careerOpportunity)
    {
        $careerOpportunity->load('subfield.major');

        return view('admin.career-opportunities.show', compact(
            'careerOpportunity'
        ));
    }

    public function edit(CareerOpportunity $careerOpportunity)
    {
        $subfields = Subfield::with('major')
            ->orderBy('name')
            ->get();

        return view('admin.career-opportunities.edit', compact(
            'careerOpportunity',
            'subfields'
        ));
    }

    public function update(Request $request, CareerOpportunity $careerOpportunity)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'job_title' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'required_skills' => 'nullable|string',
            'job_type' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'application_url' => 'nullable|url|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $careerOpportunity->update($validated);

        return redirect()->route('admin.career-opportunities.index')
            ->with('success', 'Career opportunity updated successfully.');
    }

    public function destroy(CareerOpportunity $careerOpportunity)
    {
        $careerOpportunity->delete();

        return redirect()->route('admin.career-opportunities.index')
            ->with('success', 'Career opportunity deleted successfully.');
    }
}
