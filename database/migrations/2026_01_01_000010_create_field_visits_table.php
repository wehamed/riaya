<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('field_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')->constrained('mosques');
            $table->foreignId('visitor_id')->constrained('users');
            $table->date('visit_date');
            $table->enum('purpose', ['routine_check', 'report_followup', 'project_followup', 'other'])->default('routine_check');
            $table->foreignId('related_report_id')->nullable()->constrained('maintenance_reports');
            $table->text('notes')->nullable();
            $table->enum('status', ['draft', 'submitted', 'reviewed'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_visits');
    }
};
