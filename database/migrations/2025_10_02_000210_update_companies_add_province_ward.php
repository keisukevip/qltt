<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (! Schema::hasColumn('companies', 'province_id')) {
                $table->foreignId('province_id')->nullable()->after('name')->constrained('provinces')->nullOnDelete();
            }
            if (! Schema::hasColumn('companies', 'ward_id')) {
                $table->foreignId('ward_id')->nullable()->after('province_id')->constrained('wards')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (Schema::hasColumn('companies', 'ward_id')) {
                $table->dropConstrainedForeignId('ward_id');
            }
            if (Schema::hasColumn('companies', 'province_id')) {
                $table->dropConstrainedForeignId('province_id');
            }
        });
    }
};
