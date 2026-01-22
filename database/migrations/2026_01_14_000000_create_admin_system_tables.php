<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Admins table
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->enum('role', ['superadmin', 'admin', 'manager'])->default('admin');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->text('permissions')->nullable(); // JSON format for granular permissions
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        // Activity Logs table - tracks all admin and user activities
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('actor'); // admin_id or user_id
            $table->string('action'); // 'login', 'logout', 'create', 'update', 'delete', 'payment', etc.
            $table->string('entity_type')->nullable(); // Model name affected (Customer, Transaction, etc.)
            $table->unsignedBigInteger('entity_id')->nullable(); // ID of affected model
            $table->json('changes')->nullable(); // Old and new values
            $table->text('description')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->enum('status', ['success', 'failed', 'warning'])->default('success');
            $table->timestamps();
            $table->index(['actor_id', 'actor_type']);
            $table->index(['action', 'created_at']);
            $table->index('entity_id');
        });

        // Admin Sessions table - track active admin sessions
        Schema::create('admin_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->text('token')->unique();
            $table->string('ip_address');
            $table->string('user_agent');
            $table->timestamp('last_activity_at')->useCurrent();
            $table->timestamp('expires_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamps();
            $table->index(['admin_id', 'expires_at']);
        });

        // Business Statistics Cache - for quick dashboard queries
        Schema::create('business_statistics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->integer('total_customers');
            $table->integer('active_customers');
            $table->integer('total_transactions');
            $table->integer('successful_transactions');
            $table->decimal('total_revenue', 15, 2);
            $table->decimal('average_transaction_value', 10, 2);
            $table->decimal('daily_revenue', 15, 2);
            $table->integer('new_customers');
            $table->timestamps();
        });

        // Admin Notifications table
        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->string('type'); // alert, info, warning, success
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // Additional data
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['admin_id', 'is_read']);
        });

        // Audit Trail - immutable log of all important events
        Schema::create('audit_trails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('set null');
            $table->string('action'); // 'register', 'login_attempt', 'config_change', 'transaction_approval', etc.
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address');
            $table->enum('status', ['success', 'failed'])->default('success');
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->index(['admin_id', 'created_at']);
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_trails');
        Schema::dropIfExists('admin_notifications');
        Schema::dropIfExists('business_statistics');
        Schema::dropIfExists('admin_sessions');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('admins');
    }
};
