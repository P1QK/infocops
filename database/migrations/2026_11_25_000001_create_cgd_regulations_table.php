<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cgd_regulations', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 120)->unique();
            $table->string('title');
            $table->string('category', 120)->index();
            $table->string('cancer_type', 120)->nullable()->index();
            $table->text('related_drugs')->nullable();
            $table->date('issued_date')->nullable()->index();
            $table->date('effective_date')->nullable();
            $table->string('status', 30)->default('active')->index();
            $table->text('summary')->nullable();
            $table->string('file_path');
            $table->string('original_filename');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('download_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cgd_regulations');
    }
};
