<?php

namespace App\Http\Controllers;

use App\Models\CompetitionStudent;
use Illuminate\Http\Request;

class CompetitionStudentController extends Controller
{
    public function index()
    {
        return view('competition_students.index', [
            'competitionStudents' => CompetitionStudent::all()
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subjects' => 'required|array',
            'mobile' => 'required|string|max:20'
        ]);

        CompetitionStudent::create($request->all());

        return redirect()->route('competition-students.index')->with('success', 'Competition student added successfully!');
    }

    public function update(Request $request, CompetitionStudent $competitionStudent)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subjects' => 'required|array',
            'mobile' => 'required|string|max:20'
        ]);

        $competitionStudent->update($request->all());

        return redirect()->route('competition-students.index')->with('success', 'Competition student updated successfully!');
    }

    public function destroy(CompetitionStudent $competitionStudent)
    {
        $competitionStudent->delete();
        return redirect()->route('competition-students.index')->with('success', 'Competition student deleted successfully!');
    }
}
