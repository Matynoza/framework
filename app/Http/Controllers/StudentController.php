<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('last_name')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|max:50',
            'last_name' => 'required|max:50',
            'class_name' => 'required',
            'average_grade' => 'required|numeric|between:1,5'
        ]);

        Student::create($data);
        return redirect()->route('students.index')->with('status', 'Student byl úspěšně přidán.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'first_name' => 'required|max:50',
            'last_name' => 'required|max:50',
            'class_name' => 'required',
            'average_grade' => 'required|numeric|between:1,5'
        ]);

        $student->update($data);
        return redirect()->route('students.index')->with('status', 'Údaje studenta byly upraveny.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('status', 'Student byl smazán.');
    }
}