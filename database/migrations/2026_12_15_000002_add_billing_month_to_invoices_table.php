<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('billing_month', 7)->nullable()->after('due_date');
            $table->boolean('is_monthly_auto')->default(false)->after('billing_month');
            $table->index(['project_id', 'billing_month']);
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['project_id', 'billing_month']);
            $table->dropColumn(['billing_month', 'is_monthly_auto']);
        });
    }
};
