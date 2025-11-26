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
        Schema::table('course_resources', function (Blueprint $table) {
            $table->string('file_name')->nullable()->change();
            $table->string('path')->nullable()->change();
            $table->string('mime_type')->nullable()->change();
            $table->string('video_source_type')->nullable()->after('resourse_type');
            $table->string('video_link_path')->nullable()->after('path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_resources', function (Blueprint $table) {
            $table->string('file_name',255)->nullable(false)->change();
            $table->string('path')->nullable(false)->change();
            $table->string('mime_type')->nullable(false)->change();
            $table->dropColumn('video_source_type');
            $table->dropColumn('video_link_path');
        });
    }
};
