<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('files_reports', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->enum('type', ['report', 'file'])->default('file');
            $table->string('related_module', 50)->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->string('file_path', 255);
            $table->enum('status', ['draft', 'pending_approval', 'approved', 'published', 'rejected'])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->datetime('published_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files_reports');
    }
};
