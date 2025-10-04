<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('position_id')->constrained('positions');
            $table->string('full_name');
            $table->date('birth_date')->nullable();
            $table->string('id_number');
            $table->boolean('is_vietnamese')->default(true);
            $table->enum('education_level', ['cao_dang', 'dai_hoc', 'thac_si', 'tien_si'])->nullable();
            $table->string('education_title')->nullable();
            $table->string('pedagogical_certificate')->nullable();
            $table->string('professional_certificate')->nullable();
            $table->string('other')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
