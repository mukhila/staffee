<?php

namespace Tests\Feature;

use App\Models\Client\Client;
use App\Models\Client\InfrastructureRenewal;
use App\Models\Client\Invoice;
use App\Models\Notification;
use App\Models\Project;
use App\Models\User;
use App\Services\Client\InvoiceService;
use App\Services\Client\RenewalNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonthlyInvoiceAndRenewalTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_invoice_generation_for_digital_marketing_projects_avoids_duplicates(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $client = Client::create([
            'name'      => 'Acme Digital Co',
            'email'     => 'billing@acme.test',
            'currency'  => 'INR',
            'is_active' => true,
        ]);

        $project = Project::create([
            'client_id'               => $client->id,
            'name'                    => 'Acme SEO & Paid Ads',
            'project_type'            => 'digital_marketing',
            'is_monthly_billing'      => true,
            'monthly_retainer_amount' => '25000.000000',
            'billing_day'             => 5,
            'default_tax_rate'        => '18.00',
            'monthly_deliverables'    => [
                ['description' => 'SEO Retainer', 'quantity' => '1', 'unit_price' => '15000', 'tax_rate' => '18'],
                ['description' => 'Google Ads Management', 'quantity' => '1', 'unit_price' => '10000', 'tax_rate' => '18'],
            ],
            'status'     => 'active',
            'created_by' => $admin->id,
        ]);

        $service = app(InvoiceService::class);
        $firstRun = $service->generateMonthlyInvoices('2026-12', $admin->id);

        $this->assertCount(1, $firstRun['created']);
        $invoice = $firstRun['created']->first();
        $this->assertSame('2026-12', $invoice->billing_month);
        $this->assertSame($project->id, $invoice->project_id);
        $this->assertSame('29500.000000', $invoice->total_amount);

        // Second run for the same month skips already-invoiced project
        $secondRun = $service->generateMonthlyInvoices('2026-12', $admin->id);
        $this->assertCount(0, $secondRun['created']);
        $this->assertCount(1, $secondRun['skipped']);
    }

    public function test_renewal_alerts_notify_admins_for_domain_renewal_registration_and_server_renewal(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $owner = User::factory()->create(['role' => 'staff', 'is_active' => true]);

        InfrastructureRenewal::create([
            'type'               => 'domain_renewal',
            'name'               => 'clientbrand.com',
            'notify_user_id'     => $owner->id,
            'provider'           => 'Cloudflare',
            'expiry_date'        => now()->addDays(7)->toDateString(),
            'billing_cycle'      => 'yearly',
            'renewal_cost'       => '1200.000000',
            'currency'           => 'INR',
            'notify_days_before' => '30,15,7,1',
            'status'             => 'active',
            'created_by'         => $admin->id,
        ]);

        InfrastructureRenewal::create([
            'type'               => 'domain_registration',
            'name'               => 'newlaunch.io',
            'provider'           => 'Namecheap',
            'expiry_date'        => now()->addDays(2)->toDateString(),
            'billing_cycle'      => 'one_time',
            'renewal_cost'       => '3500.000000',
            'currency'           => 'INR',
            'notify_days_before' => '30,15,7,1',
            'status'             => 'pending_registration',
            'created_by'         => $admin->id,
        ]);

        InfrastructureRenewal::create([
            'type'               => 'server_renewal',
            'name'               => 'prod-web-01',
            'provider'           => 'AWS',
            'expiry_date'        => now()->subDay()->toDateString(),
            'billing_cycle'      => 'monthly',
            'renewal_cost'       => '8500.000000',
            'currency'           => 'INR',
            'notify_days_before' => '30,15,7,1',
            'status'             => 'active',
            'created_by'         => $admin->id,
        ]);

        $summary = app(RenewalNotificationService::class)->checkAndNotify();

        $this->assertSame(3, $summary['checked']);
        $this->assertSame(3, $summary['notified']);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $admin->id,
            'type'    => 'domain_renewal',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $owner->id,
            'type'    => 'domain_renewal',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $admin->id,
            'type'    => 'domain_registration',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $admin->id,
            'type'    => 'server_renewal',
        ]);
    }
}
