<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->string('student_type'); // 'school' or 'competition'
            $table->decimal('amount', 10, 2);
            $table->decimal('original_amount', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->string('discount_type')->default('percentage'); // 'percentage' or 'fixed'
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->string('payment_method');
            $table->json('fee_breakdown');
            $table->unsignedBigInteger('recorded_by');
            $table->date('payment_date');
            $table->timestamps();

            $table->foreign('recorded_by')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_payments');
    }
};
