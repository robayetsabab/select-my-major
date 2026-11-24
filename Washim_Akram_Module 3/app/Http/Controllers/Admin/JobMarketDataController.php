<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobMarketData;
use App\Models\Subfield;
use Illuminate\Http\Request;

class JobMarketDataController extends Controller
{
    public function index(Request $request)
    {
        $query = JobMarketData::with('subfield.major');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('industry', 'like', "%{$search}%")
                    ->orWhere('job_role', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $jobMarketData = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.job-market-data.index', compact(
            'jobMarketData',
            'subfields'
        ));
    }

    public function create()
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.job-market-data.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'industry' => 'required|string|max:255',
            'job_role' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'demand_level' => 'nullable|string|max:255',
            'average_salary' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'data_year' => 'nullable|digits:4',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        JobMarketData::create($validated);

        return redirect()
            ->route('admin.job-market-data.index')
            ->with('success', 'Job market data created successfully.');
    }

    public function show(JobMarketData $jobMarketData)
    {
        $jobMarketData->load('subfield.major');

        return view('admin.job-market-data.show', compact(
            'jobMarketData'
        ));
    }

    public function edit(JobMarketData $jobMarketData)
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.job-market-data.edit', compact(
            'jobMarketData',
            'subfields'
        ));
    }

    public function update(Request $request, JobMarketData $jobMarketData)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'industry' => 'required|string|max:255',
            'job_role' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'demand_level' => 'nullable|string|max:255',
            'average_salary' => 'nullable|string|max:255',
            'experience_level' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'data_year' => 'nullable|digits:4',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $jobMarketData->update($validated);

        return redirect()
            ->route('admin.job-market-data.index')
            ->with('success', 'Job market data updated successfully.');
    }

    public function destroy(JobMarketData $jobMarketData)
    {
        $jobMarketData->delete();

        return redirect()
            ->route('admin.job-market-data.index')
            ->with('success', 'Job market data deleted successfully.');
    }
}
