<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'student_type',
        'amount',
        'original_amount',
        'discount',
        'discount_type',
        'discount_amount',
        'payment_method',
        'fee_breakdown',
        'recorded_by',
        'payment_date'
    ];

    protected $casts = [
        'fee_breakdown' => 'array',
        'payment_date' => 'date'
    ];

    public function recordedByUser()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
