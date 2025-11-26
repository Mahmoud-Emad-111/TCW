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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique()->nullable();
            $table->string('sub_title')->nullable();
            $table->foreignId('category_id')->nullable();
            $table->foreignId('sub_category_id')->nullable();
            $table->foreignId('instructor_id')->nullable();
            $table->string('learning_topic')->nullable();
            $table->text('requirements')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price')->default(0);
            $table->boolean('status')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('greetings')->nullable();
            $table->string('congratulation_message')->nullable();
            $table->string('thumb')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
