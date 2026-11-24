<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'student');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Email Verification Filter
        if ($request->filled('verification')) {
            if ($request->verification === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->verification === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        $students = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    // Show Student Details
    public function show(User $student)
    {
        abort_unless($student->role === 'student', 404);

        return view('admin.students.show', compact('student'));
    }

    // Edit Student
    public function edit(User $student)
    {
        abort_unless($student->role === 'student', 404);

        return view('admin.students.edit', compact('student'));
    }

    // Update Student
    public function update(Request $request, User $student)
    {
        abort_unless($student->role === 'student', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($student->id),
            ],
        ]);

        // Reset email verification if email changes
        if ($student->email !== $validated['email']) {
            $student->email_verified_at = null;
        }

        $student->name = $validated['name'];
        $student->email = $validated['email'];
        $student->save();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student updated successfully.');
    }

    // Delete Student
    public function destroy(User $student)
    {
        abort_unless($student->role === 'student', 404);

        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
