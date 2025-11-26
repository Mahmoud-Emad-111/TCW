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
        Schema::create('enrollment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id');
            $table->foreignId('user_id');
            $table->foreignId('instructor_id');
            $table->foreignId('enrollment_details_id')->nullable();
            $table->foreignId('course_id');
            $table->decimal('admin_expense')->default(0);
            $table->decimal('instructor_expense')->default(0);
            $table->decimal('admin_commission')->default(0);
            $table->decimal('instructor_commission')->default(0);
            $table->decimal('tax')->default(0);
            $table->decimal('other_charges')->default(0);
            $table->decimal('amount')->default(0);
            $table->string('status'); //pending,failed,success
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollment_transactions');
    }
};
