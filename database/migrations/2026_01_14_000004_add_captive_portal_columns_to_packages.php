<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            // Add missing columns for captive portal
            if (!Schema::hasColumn('packages', 'duration_minutes')) {
                $table->integer('duration_minutes')->default(60)->after('validity_days');
            }
            if (!Schema::hasColumn('packages', 'duration_label')) {
                $table->string('duration_label')->nullable()->after('duration_minutes');
            }
            if (!Schema::hasColumn('packages', 'speed_mbps')) {
                $table->integer('speed_mbps')->nullable()->after('duration_label');
            }
            if (!Schema::hasColumn('packages', 'speed_label')) {
                $table->string('speed_label')->nullable()->after('speed_mbps');
            }
            if (!Schema::hasColumn('packages', 'is_popular')) {
                $table->boolean('is_popular')->default(false)->after('speed_label');
            }
            if (!Schema::hasColumn('packages', 'icon')) {
                $table->string('icon')->nullable()->after('is_popular');
            }
            if (!Schema::hasColumn('packages', 'color')) {
                $table->string('color')->nullable()->after('icon');
            }
            if (!Schema::hasColumn('packages', 'gradient_from')) {
                $table->string('gradient_from')->nullable()->after('color');
            }
            if (!Schema::hasColumn('packages', 'gradient_to')) {
                $table->string('gradient_to')->nullable()->after('gradient_from');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'duration_minutes',
                'duration_label',
                'speed_mbps',
                'speed_label',
                'is_popular',
                'icon',
                'color',
                'gradient_from',
                'gradient_to',
            ]);
        });
    }
};
