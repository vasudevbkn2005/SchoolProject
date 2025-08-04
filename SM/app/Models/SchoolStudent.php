<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'class',
        'mobile',
        'fees_status'
    ];

    public function feePayments()
    {
        return $this->hasMany(FeePayment::class, 'student_id')->where('student_type', 'school');
    }

    public function getFeesStatusAttribute($value)
    {
        return $this->feePayments()->exists() ? 'Paid' : 'Pending';
    }
}
