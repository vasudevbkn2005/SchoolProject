<?php

namespace App\Http\Controllers;

use App\Models\SchoolStudent;
use Illuminate\Http\Request;

class SchoolStudentController extends Controller
{
    public function index()
    {
        return view('school_students.index', [
            'students' => SchoolStudent::all()
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class' => 'required|string',
            'mobile' => 'required|string|max:20'
        ]);

        SchoolStudent::create($request->all());

        return redirect()->route('school-students.index')->with('success', 'School student added successfully!');
    }

    public function update(Request $request, SchoolStudent $schoolStudent)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class' => 'required|string',
            'mobile' => 'required|string|max:20'
        ]);

        $schoolStudent->update($request->all());

        return redirect()->route('school-students.index')->with('success', 'School student updated successfully!');
    }

    public function destroy(SchoolStudent $schoolStudent)
    {
        $schoolStudent->delete();
        return redirect()->route('school-students.index')->with('success', 'School student deleted successfully!');
    }
}
