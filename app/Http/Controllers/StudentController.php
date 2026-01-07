<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'course' => 'required',
        ]);

        Student::create($request->all());

        return redirect('/')->with('success', 'Student Added Successfully');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => "required|email|unique:students,email,$id",
            'course' => 'required',
        ]);

        $student->update($request->all());

        return redirect('/')->with('success', 'Student Updated Successfully');
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();

        return redirect('/')->with('success', 'Student Deleted Successfully');
    }
}
