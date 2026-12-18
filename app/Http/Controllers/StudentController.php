<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    private const PER_PAGE = 10;

    public function index(): View
    {
        return view('student.index');
    }

    public function data(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $search = trim($validated['search'] ?? '');
        $query = Student::query();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $totalStudents = (clone $query)->count();
        $lastPage = max(1, (int) ceil($totalStudents / self::PER_PAGE));
        $currentPage = min((int) ($validated['page'] ?? 1), $lastPage);
        $students = $query
            ->orderBy('id')
            ->skip(($currentPage - 1) * self::PER_PAGE)
            ->take(self::PER_PAGE)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json([
            'students' => $students,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
        ]);
    }

    public function create(): View
    {
        return view('student.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully');
    }

    public function show(Student $student): View
    {
        return view('student.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('student.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate($this->rules($student));

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student edited successfully');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'max:256',
                'email',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'date_of_birth' => ['required', 'date'],
        ];
    }
}
