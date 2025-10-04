<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1) Add province_id to wards as nullable first for backfill
        if (Schema::hasTable('wards') && ! Schema::hasColumn('wards', 'province_id')) {
            Schema::table('wards', function (Blueprint $table) {
                $table->foreignId('province_id')->nullable()->after('name')->constrained('provinces')->cascadeOnDelete();
            });
        }

        // 2) Backfill wards.province_id from districts.province_id (if districts table exists)
        if (Schema::hasTable('wards') && Schema::hasTable('districts') && Schema::hasColumn('wards', 'district_id')) {
            DB::statement('UPDATE wards w JOIN districts d ON w.district_id = d.id SET w.province_id = d.province_id WHERE w.province_id IS NULL');
        }

        // 3) Make wards.province_id not null
        if (Schema::hasTable('wards')) {
            Schema::table('wards', function (Blueprint $table) {
                $table->foreignId('province_id')->nullable(false)->change();
            });
        }

        // 4) Drop wards.district_id
        if (Schema::hasTable('wards') && Schema::hasColumn('wards', 'district_id')) {
            Schema::table('wards', function (Blueprint $table) {
                $table->dropConstrainedForeignId('district_id');
            });
        }

        // 5) Drop centers.district_id
        if (Schema::hasTable('centers') && Schema::hasColumn('centers', 'district_id')) {
            Schema::table('centers', function (Blueprint $table) {
                $table->dropConstrainedForeignId('district_id');
            });
        }

        // 6) Drop districts table
        if (Schema::hasTable('districts')) {
            Schema::drop('districts');
        }
    }

    public function down(): void
    {
        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->foreignId('province_id')->constrained('provinces')->cascadeOnDelete();
            $table->timestamps();
        });

        if (Schema::hasTable('wards')) {
            Schema::table('wards', function (Blueprint $table) {
                if (Schema::hasColumn('wards', 'province_id')) {
                    $table->dropConstrainedForeignId('province_id');
                }
                $table->foreignId('district_id')->constrained('districts')->cascadeOnDelete();
            });
        }

        Schema::table('centers', function (Blueprint $table) {
            $table->foreignId('district_id')->after('province_id')->constrained('districts');
        });
    }
};
