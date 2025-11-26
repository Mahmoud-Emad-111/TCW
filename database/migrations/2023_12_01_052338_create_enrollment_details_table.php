<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enrollment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id');
            $table->foreignId('user_id');
            $table->foreignId('instructor_id');
            $table->foreignId('course_id');
            $table->decimal('complition_status')->default(0);
            $table->decimal('price')->default(0);
            $table->decimal('discount')->default(0);
            $table->string('coupon_code')->nullable();
            $table->decimal('coupon_discount')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollment_details');
    }
};
