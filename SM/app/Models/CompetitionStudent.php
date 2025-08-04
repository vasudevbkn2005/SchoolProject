<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitionStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subjects',
        'mobile',
        'fees_status'
    ];

    protected $casts = [
        'subjects' => 'array'
    ];

    public function feePayments()
    {
        return $this->hasMany(FeePayment::class, 'student_id')->where('student_type', 'competition');
    }

    public function getFeesStatusAttribute($value)
    {
        return $this->feePayments()->exists() ? 'Paid' : 'Pending';
    }
}
