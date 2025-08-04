<?php

namespace App\Http\Controllers;

use App\Models\SchoolStudent;
use App\Models\CompetitionStudent;
use App\Models\Teacher;
use App\Models\FeePayment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $schoolStudents = SchoolStudent::with('feePayments')->get();
        $competitionStudents = CompetitionStudent::with('feePayments')->get();
        $teachers = Teacher::all();
        
        return view('dashboard', compact('schoolStudents', 'competitionStudents', 'teachers'));
    }
}
