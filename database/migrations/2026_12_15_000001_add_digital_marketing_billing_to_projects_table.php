<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->nullOnDelete();
            $table->string('project_type', 40)->default('general')->after('name');
            $table->boolean('is_monthly_billing')->default(false)->after('budget_hours');
            $table->decimal('monthly_retainer_amount', 18, 6)->nullable()->after('is_monthly_billing');
            $table->unsignedTinyInteger('billing_day')->default(1)->after('monthly_retainer_amount');
            $table->decimal('default_tax_rate', 5, 2)->default(0)->after('billing_day');
            $table->json('monthly_deliverables')->nullable()->after('default_tax_rate');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('client_id');
            $table->dropColumn([
                'project_type',
                'is_monthly_billing',
                'monthly_retainer_amount',
                'billing_day',
                'default_tax_rate',
                'monthly_deliverables',
            ]);
        });
    }
};
