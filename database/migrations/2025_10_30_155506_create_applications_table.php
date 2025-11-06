<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // important: référencer la bonne table
            $table->foreignId('job_id')->constrained(table: 'job_offers')->onDelete('cascade');
            $table->text('cover_letter')->nullable();
            $table->string('cv_path')->nullable();
            $table->enum('status', ['submitted', 'reviewed', 'rejected'])->default('submitted');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};

