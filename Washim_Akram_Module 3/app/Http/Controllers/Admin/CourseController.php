<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Subfield;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('subfield.major');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('subfield_id')) {
            $query->where('subfield_id', $request->subfield_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.courses.index', compact('courses', 'subfields'));
    }

    public function create()
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.courses.create', compact('subfields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'name' => 'required|string|max:255',
            'provider' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'course_url' => 'nullable|url|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Course::create($validated);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load('subfield.major');

        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $subfields = Subfield::with('major')->orderBy('name')->get();

        return view('admin.courses.edit', compact('course', 'subfields'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'subfield_id' => 'required|exists:subfields,id',
            'name' => 'required|string|max:255',
            'provider' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'course_url' => 'nullable|url|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
