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
        if (Schema::hasTable('faqs')) {
            if (!Schema::hasColumn('faqs', 'question')) {
                Schema::table('faqs', function (Blueprint $table) {
                    $table->text('question')->nullable()->after('id');
                });
            }

            if (!Schema::hasColumn('faqs', 'answer')) {
                Schema::table('faqs', function (Blueprint $table) {
                    $table->longText('answer')->nullable()->after('question');
                });
            }

            if (!Schema::hasColumn('faqs', 'is_active')) {
                Schema::table('faqs', function (Blueprint $table) {
                    $table->boolean('is_active')->default(true)->after('answer');
                });
            }

            if (!Schema::hasColumn('faqs', 'ordering')) {
                Schema::table('faqs', function (Blueprint $table) {
                    $table->integer('ordering')->default(0)->after('is_active');
                });
            }
        } else {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->text('question')->nullable();
                $table->longText('answer')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('ordering')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('faqs')) {
            Schema::table('faqs', function (Blueprint $table) {
                if (Schema::hasColumn('faqs', 'ordering')) {
                    $table->dropColumn('ordering');
                }
                if (Schema::hasColumn('faqs', 'is_active')) {
                    $table->dropColumn('is_active');
                }
                if (Schema::hasColumn('faqs', 'answer')) {
                    $table->dropColumn('answer');
                }
                if (Schema::hasColumn('faqs', 'question')) {
                    $table->dropColumn('question');
                }
            });
        }
    }
};
