<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('governance_records', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->enum('type', ['policy', 'disclosure', 'meeting_minutes', 'other'])->default('other');
            $table->text('description')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->date('disclosure_date')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('governance_records');
    }
};
