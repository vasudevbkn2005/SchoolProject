<?php

namespace App\Http\Controllers;

use App\Models\SchoolStudent;
use App\Models\CompetitionStudent;
use App\Models\FeePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeeController extends Controller
{
    private $feeStructure = [
        'school_classes' => [
            'Grade 8' => ['tuition_fee' => 500, 'lab_fee' => 100, 'library_fee' => 50],
            'Grade 9' => ['tuition_fee' => 600, 'lab_fee' => 120, 'library_fee' => 60],
            'Grade 10' => ['tuition_fee' => 700, 'lab_fee' => 140, 'library_fee' => 70],
            'Grade 11' => ['tuition_fee' => 800, 'lab_fee' => 160, 'library_fee' => 80],
            'Grade 12' => ['tuition_fee' => 900, 'lab_fee' => 180, 'library_fee' => 90],
        ],
        'competition_subjects' => [
            'Math' => 300,
            'Physics' => 350,
            'Chemistry' => 400,
            'Biology' => 380,
            'English' => 250,
            'History' => 200,
        ]
    ];

    public function calculate($type, $id)
    {
        if ($type === 'school') {
            $student = SchoolStudent::findOrFail($id);
            $feeBreakdown = $this->feeStructure['school_classes'][$student->class] ?? [];
        } else {
            $student = CompetitionStudent::findOrFail($id);
            $feeBreakdown = [];
            foreach ($student->subjects as $subject) {
                if (isset($this->feeStructure['competition_subjects'][$subject])) {
                    $feeBreakdown[$subject] = $this->feeStructure['competition_subjects'][$subject];
                }
            }
        }

        $totalAmount = array_sum($feeBreakdown);

        return response()->json([
            'student' => $student,
            'fee_breakdown' => $feeBreakdown,
            'total_amount' => $totalAmount
        ]);
    }

    public function submit(Request $request, $type, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'original_amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'discount_type' => 'required|in:percentage,fixed',
            'payment_method' => 'required|string',
            'payment_date' => 'required|date',
            'fee_breakdown' => 'required|array'
        ]);

        // Calculate discount amount
        $discountAmount = 0;
        if ($request->discount > 0) {
            if ($request->discount_type === 'percentage') {
                $discountAmount = ($request->original_amount * $request->discount) / 100;
            } else {
                $discountAmount = $request->discount;
            }
        }

        FeePayment::create([
            'student_id' => $id,
            'student_type' => $type,
            'amount' => $request->amount,
            'original_amount' => $request->original_amount,
            'discount' => $request->discount,
            'discount_type' => $request->discount_type,
            'discount_amount' => $discountAmount,
            'payment_method' => $request->payment_method,
            'fee_breakdown' => $request->fee_breakdown,
            'recorded_by' => Auth::id(),
            'payment_date' => $request->payment_date
        ]);

        return redirect()->route('dashboard')->with('success', 'Fees submitted successfully!');
    }

    public function history($type, $id)
    {
        $payments = FeePayment::with('recordedByUser')
            ->where('student_id', $id)
            ->where('student_type', $type)
            ->orderBy('payment_date', 'desc')
            ->get();

        if ($type === 'school') {
            $student = SchoolStudent::findOrFail($id);
        } else {
            $student = CompetitionStudent::findOrFail($id);
        }

        return response()->json([
            'student' => $student,
            'payments' => $payments
        ]);
    }
}
