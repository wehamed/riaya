<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mosques', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('code', 50)->unique();
            $table->foreignId('region_id')->constrained('regions');
            $table->string('city', 100)->nullable();
            $table->string('neighborhood', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('capacity')->unsigned()->nullable();
            $table->string('imam_name', 150)->nullable();
            $table->string('imam_phone', 20)->nullable();
            $table->string('muezzin_name', 150)->nullable();
            $table->year('construction_year')->nullable();
            $table->enum('ownership_type', ['waqf', 'private', 'government'])->nullable();
            $table->enum('status', ['active', 'under_maintenance', 'closed'])->default('active');
            $table->string('cover_image_path', 255)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mosques');
    }
};
