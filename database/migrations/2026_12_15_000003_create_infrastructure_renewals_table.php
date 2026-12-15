<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infrastructure_renewals', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['domain_renewal', 'domain_registration', 'server_renewal']);
            $table->string('name', 180);
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('notify_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('provider', 120)->nullable();
            $table->string('account_reference', 150)->nullable();
            $table->date('registered_at')->nullable();
            $table->date('expiry_date');
            $table->enum('billing_cycle', ['monthly', 'quarterly', 'yearly', 'biennial', 'one_time'])->default('yearly');
            $table->decimal('renewal_cost', 18, 6)->default(0);
            $table->string('currency', 3)->default('INR');
            $table->boolean('auto_renew')->default(false);
            $table->string('notify_days_before', 60)->default('30,15,7,1');
            $table->enum('status', ['active', 'expiring_soon', 'expired', 'renewed', 'pending_registration', 'cancelled'])->default('active');
            $table->timestamp('last_notified_at')->nullable();
            $table->integer('last_notified_threshold')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['type', 'status', 'expiry_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructure_renewals');
    }
};
