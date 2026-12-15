<?php

namespace App\Console\Commands;

use App\Services\Client\RenewalNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckInfrastructureRenewals extends Command
{
    protected $signature = 'renewals:check
                            {--date= : Simulate checking on this date (YYYY-MM-DD)}
                            {--force : Send notifications even if threshold was already notified}';

    protected $description = 'Check Domain Renewal, Domain Registration, and Server Renewal dates and dispatch alerts';

    public function handle(RenewalNotificationService $service): int
    {
        $asOf = $this->option('date') ? Carbon::parse($this->option('date')) : null;
        $result = $service->checkAndNotify($asOf, (bool) $this->option('force'));

        $this->info("Renewals checked: {$result['checked']} | Notifications sent: {$result['notified']} | Status updates: {$result['updated']}");

        return self::SUCCESS;
    }
}
