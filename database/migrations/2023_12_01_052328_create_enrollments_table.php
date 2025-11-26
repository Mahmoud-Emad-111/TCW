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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->bigInteger('id');
            $table->primary('id');
            $table->foreignId('user_id');
            $table->string('payment_method');
            $table->string('payment_status');
            $table->string('status'); //pending,enrolled,cancelled,completed
            $table->decimal('coupon_discount')->default(0);
            $table->decimal('promotional_discount')->default(0);
            $table->decimal('tax')->default(0);
            $table->decimal('other_charges')->default(0);
            $table->decimal('amount')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
