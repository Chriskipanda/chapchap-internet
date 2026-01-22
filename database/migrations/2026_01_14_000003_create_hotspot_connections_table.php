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
        Schema::create('hotspot_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('package_id')->nullable()->constrained()->onDelete('set null');
            $table->string('ip_address')->index();
            $table->string('mac_address')->index();
            $table->string('device_name')->nullable();
            $table->string('connection_type')->default('wifi'); // wifi, ethernet, mobile
            $table->integer('bandwidth_limit')->nullable(); // In Kbps
            $table->decimal('data_used', 10, 2)->default(0); // In MB
            $table->dateTime('connected_at');
            $table->dateTime('disconnected_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->string('session_token')->unique()->index();
            $table->string('location')->nullable(); // Store location/area
            $table->timestamps();
            $table->softDeletes();

            // Composite indexes
            $table->index(['user_id', 'is_active']);
            $table->index(['ip_address', 'mac_address']);
            $table->index('connected_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotspot_connections');
    }
};
