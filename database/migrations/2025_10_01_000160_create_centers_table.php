<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('centers', function (Blueprint $table) {
            $table->id();
            $table->string('center_code')->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('center_type_id')->constrained('center_types');
            $table->string('name');
            $table->string('address_detail');
            $table->foreignId('province_id')->constrained('provinces');
            $table->foreignId('district_id')->constrained('districts');
            $table->foreignId('ward_id')->constrained('wards');
            $table->string('contact_phone');
            $table->string('director_name');
            $table->string('establishment_decision_number');
            $table->date('effective_date');
            $table->date('expiry_date')->nullable();
            $table->string('email');
            $table->timestamps();
        });

        Schema::create('center_teaching_content', function (Blueprint $table) {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('teaching_content_id')->constrained('teaching_contents')->cascadeOnDelete();
            $table->unique(['center_id', 'teaching_content_id']);
        });

        Schema::create('center_target', function (Blueprint $table) {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('target_id')->constrained('targets')->cascadeOnDelete();
            $table->unique(['center_id', 'target_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('center_target');
        Schema::dropIfExists('center_teaching_content');
        Schema::dropIfExists('centers');
    }
};
