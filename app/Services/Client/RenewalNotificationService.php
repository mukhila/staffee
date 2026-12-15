<?php

namespace App\Services\Client;

use App\Models\Client\InfrastructureRenewal;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\InfrastructureRenewalNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RenewalNotificationService
{
    /**
     * Inspect all active/pending renewals, update statuses, and dispatch alerts
     * for Domain Renewal, Domain Registration, and Server Renewal thresholds.
     *
     * @return array{checked: int, notified: int, updated: int}
     */
    public function checkAndNotify(?Carbon $asOf = null, bool $force = false): array
    {
        $today = ($asOf ? $asOf->copy() : Carbon::today())->startOfDay();

        $renewals = InfrastructureRenewal::with(['client', 'project', 'notifyUser'])
            ->whereNotIn('status', ['cancelled', 'renewed'])
            ->get();

        $admins = User::where('role', 'admin')
            ->where('is_active', true)
            ->get();

        $checked = 0;
        $notified = 0;
        $updated = 0;

        foreach ($renewals as $renewal) {
            $checked++;
            $daysRemaining = (int) $today->diffInDays($renewal->expiry_date->copy()->startOfDay(), false);
            $thresholds = $renewal->thresholds();
            $maxThreshold = max($thresholds);

            // Sync lifecycle status
            $newStatus = $renewal->status;
            if ($daysRemaining < 0) {
                $newStatus = 'expired';
            } elseif ($daysRemaining <= $maxThreshold) {
                $newStatus = $renewal->type === 'domain_registration' && $renewal->status === 'pending_registration'
                    ? 'pending_registration'
                    : 'expiring_soon';
            } elseif ($renewal->status === 'expiring_soon' || $renewal->status === 'expired') {
                $newStatus = 'active';
            }

            if ($newStatus !== $renewal->status) {
                $renewal->status = $newStatus;
                $updated++;
            }

            // Determine lowest threshold crossed (0 = due today or overdue)
            $matchedThreshold = null;
            if ($daysRemaining <= 0) {
                $matchedThreshold = 0;
            } else {
                $crossed = array_filter($thresholds, fn ($t) => $daysRemaining <= $t);
                if (! empty($crossed)) {
                    $matchedThreshold = min($crossed);
                }
            }

            if ($matchedThreshold === null) {
                if ($renewal->isDirty('status')) {
                    $renewal->save();
                }
                continue;
            }

            $alreadyNotifiedSameThreshold = ! $force
                && $renewal->last_notified_threshold === $matchedThreshold
                && ($matchedThreshold > 0 || ($renewal->last_notified_at && $renewal->last_notified_at->greaterThan($today->copy()->subDays(7))));

            if ($alreadyNotifiedSameThreshold) {
                if ($renewal->isDirty('status')) {
                    $renewal->save();
                }
                continue;
            }

            $recipients = $admins->keyBy('id');
            if ($renewal->notifyUser && $renewal->notifyUser->is_active) {
                $recipients->put($renewal->notifyUser->id, $renewal->notifyUser);
            }

            [$title, $message] = $this->buildAlertCopy($renewal, $daysRemaining);
            $url = route('admin.renewals.index', ['type' => $renewal->type]);

            foreach ($recipients as $recipient) {
                Notification::send(
                    $recipient->id,
                    $renewal->type,
                    $title,
                    $message,
                    $url
                );

                try {
                    if ($recipient->email && config('mail.default') !== 'log') {
                        $recipient->notify(new InfrastructureRenewalNotification($renewal, $daysRemaining));
                    }
                } catch (\Throwable $e) {
                    Log::warning("Renewal email alert skipped for user #{$recipient->id}: {$e->getMessage()}");
                }
            }

            $renewal->last_notified_threshold = $matchedThreshold;
            $renewal->last_notified_at = now();
            $renewal->save();
            $notified++;
        }

        return compact('checked', 'notified', 'updated');
    }

    /**
     * Mark a renewal as completed and advance the next expiry date based on cycle.
     */
    public function markRenewed(InfrastructureRenewal $renewal, ?string $nextExpiryDate = null): InfrastructureRenewal
    {
        $renewal->refresh();

        if ($nextExpiryDate) {
            $nextDate = Carbon::parse($nextExpiryDate);
            $nextStatus = 'active';
        } else {
            $base = $renewal->expiry_date->copy();
            $nextDate = match ($renewal->billing_cycle) {
                'monthly'   => $base->addMonth(),
                'quarterly' => $base->addMonths(3),
                'yearly'    => $base->addYear(),
                'biennial'  => $base->addYears(2),
                default     => $base,
            };
            $nextStatus = $renewal->billing_cycle === 'one_time' ? 'renewed' : 'active';
        }

        $renewal->update([
            'expiry_date'             => $nextDate->toDateString(),
            'status'                  => $nextStatus,
            'last_notified_threshold' => null,
            'last_notified_at'        => null,
        ]);

        return $renewal->fresh();
    }

    private function buildAlertCopy(InfrastructureRenewal $renewal, int $daysRemaining): array
    {
        $typeLabel = $renewal->typeLabel();
        $clientPart = $renewal->client ? " ({$renewal->client->name})" : '';
        $providerPart = $renewal->provider ? " via {$renewal->provider}" : '';

        if ($daysRemaining < 0) {
            $days = abs($daysRemaining);
            $title = "{$typeLabel} Overdue: {$renewal->name}";
            $message = "{$renewal->name}{$clientPart}{$providerPart} expired {$days} day(s) ago on {$renewal->expiry_date->format('d M Y')}.";
        } elseif ($daysRemaining === 0) {
            $title = "{$typeLabel} Due Today: {$renewal->name}";
            $message = "{$renewal->name}{$clientPart}{$providerPart} is due today ({$renewal->expiry_date->format('d M Y')}).";
        } else {
            $title = "{$typeLabel} in {$daysRemaining}d: {$renewal->name}";
            $message = "{$renewal->name}{$clientPart}{$providerPart} expires on {$renewal->expiry_date->format('d M Y')} ({$daysRemaining} day(s) remaining).";
        }

        return [$title, $message];
    }
}
