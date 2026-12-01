<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('downloadable_forms', function (Blueprint $table) {
            $table->id();
            $table->string('form_code', 60)->nullable()->index();
            $table->string('title');
            $table->string('agency', 120)->index();
            $table->string('category', 120)->index();
            $table->string('drug_group')->nullable();
            $table->string('version', 50)->nullable();
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('original_filename');
            $table->string('file_extension', 20);
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloadable_forms');
    }
};
