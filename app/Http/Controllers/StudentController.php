<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display student page only
    public function index()
    {
        return view('students.index');
    }

    // Load, search and paginate students
    public function data(Request $request)
    {
        // Get search term
        $search = $request->query('search', '');

        // Get requested page
        $page = max(1, (int) $request->query('page', 1));

        // Students per page
        $perPage = 10;

        // Create student query
        $query = Student::query();

        // Apply search condition
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Get total matching students
        $total = $query->count();

        // Calculate last page
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Retrieve students for requested page
        $students = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return JSON response
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // Show create form
    public function create()
    {
        return view('students.create');
    }

    // Store student
    public function store(Request $request)
    {
        $request->validate($this->rules());

        Student::create($request->all());

        return redirect()->route('students.index');
    }

    // Show student
    public function show(Student $student)
    {
        //
    }

    // Show edit form
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update student
    public function update(Request $request, Student $student)
    {
        $request->validate($this->rules($student));

        $student->update($request->all());

        return redirect()->route('students.index');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index');
    }

    // Validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required',
            'email' => [
                'required',
                'email',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required',
            'address' => 'nullable',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
