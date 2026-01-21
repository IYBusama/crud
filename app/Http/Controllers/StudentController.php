<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // READ
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // CREATE FORM
    public function create()
    {
        return view('students.create');
    }

    // STORE DATA
    public function store(Request $request)
    {
        Student::create($request->all());
        return redirect()->route('students.index');
    }

    // EDIT FORM
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return redirect()->route('students.index');
    }

    // DELETE DATA
    public function destroy($id)
    {
        Student::destroy($id);
        return redirect()->route('students.index');
    }
}
