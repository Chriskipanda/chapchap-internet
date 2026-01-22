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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('cascade');
            $table->string('mac_address')->unique(); // Unique device identifier
            $table->string('device_name')->nullable(); // e.g., "iPhone 13", "Samsung Galaxy S21"
            $table->string('device_type')->nullable(); // e.g., "smartphone", "laptop", "tablet"
            $table->string('os_type')->nullable(); // e.g., "iOS", "Android", "Windows", "macOS"
            $table->string('os_version')->nullable();
            $table->string('brand')->nullable(); // e.g., "Apple", "Samsung"
            $table->string('model')->nullable();
            $table->text('user_agent')->nullable(); // Browser/app info
            $table->string('ip_address')->nullable(); // Last known IP
            $table->enum('status', ['active', 'blocked', 'revoked', 'inactive'])->default('active');
            $table->text('block_reason')->nullable(); // Reason for blocking/revocation
            $table->timestamp('last_connected_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->foreignId('blocked_by')->nullable()->constrained('admins')->onDelete('set null'); // Which admin blocked it
            $table->integer('connection_count')->default(0); // Track number of connections
            $table->json('metadata')->nullable(); // Additional device info stored as JSON
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('mac_address');
            $table->index('customer_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
