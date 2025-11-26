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
        Schema::create('promotional_discounts', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('code')->unique()->nullable();
            $table->string('promotion_type');
            $table->string('discount_on');
            $table->string('discount_type',15);
            $table->decimal('amount',23,3);
            $table->decimal('min_purchase')->nullable();
            $table->decimal('max_discount')->nullable();
            $table->integer('limit_per_user')->default(0);
            $table->date('start_at')->nullable();
            $table->date('end_at')->nullable();
            $table->foreignId('category_id')->nullable();
            $table->foreignId('course_id')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotional_discounts');
    }
};
