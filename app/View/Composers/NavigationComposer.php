<?php

namespace App\View\Composers;

use App\Models\AttendanceRegularization;
use App\Models\Client\InfrastructureRenewal;
use App\Models\Email;
use App\Models\HR\PromotionRequest;
use App\Models\HR\ResignationRequest;
use App\Models\HR\TerminationRequest;
use App\Models\HR\TransferRequest;
use App\Models\HR\WarningRecord;
use App\Models\Leave\CompOffCredit;
use App\Models\LeaveRequest;
use App\Models\Message;
use App\Models\Monitoring\MonitoringSession;
use App\Models\Payroll\PayrollAdjustment;
use App\Models\Shift\AttendanceException;
use App\Models\TimeTracker;
use App\Services\Reports\ReportService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class NavigationComposer
{
    public function compose(View $view): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $navCounts = [
            'unread_notifications' => $user->unreadNotificationsCount(),
            'unread_chat' => Message::where('to_id', $user->id)->whereNull('read_at')->count(),
            'unread_mail' => Email::where('to_id', $user->id)->whereNull('read_at')->count(),
            'pending_leaves' => $user->hasPermission('approve-leave')
                ? LeaveRequest::where('status', 'pending')->count()
                : 0,
            'pending_comp_off' => $user->hasPermission('approve-leave')
                ? CompOffCredit::where('status', 'pending')->count()
                : 0,
            'pending_regularizations' => $user->hasPermission('manage-attendance')
                ? AttendanceRegularization::where('status', 'pending')->count()
                : 0,
            'pending_exceptions' => $user->isAdmin()
                ? AttendanceException::where('status', 'pending')->whereDate('date', '>=', now()->subDays(7))->count()
                : 0,
            'pending_promotions' => $user->isAdmin()
                ? PromotionRequest::whereIn('status', ['pending_manager', 'manager_approved', 'hr_approved'])->count()
                : 0,
            'pending_resignations' => $user->isAdmin()
                ? ResignationRequest::whereIn('status', ['manager_reviewing', 'manager_accepted'])->count()
                : 0,
            'active_terminations' => $user->isAdmin()
                ? TerminationRequest::whereNotIn('status', ['completed', 'cancelled'])->count()
                : 0,
            'pending_transfers' => $user->isAdmin()
                ? TransferRequest::where('status', 'pending')->count()
                : 0,
            'active_warnings' => $user->isAdmin()
                ? WarningRecord::whereNull('resolved_at')->count()
                : 0,
            'pending_adjustments' => $user->isAdmin()
                ? PayrollAdjustment::where('status', 'pending')->count()
                : 0,
            'pending_time_approvals' => $user->isAdmin()
                ? TimeTracker::where('approval_status', 'pending')->count()
                : 0,
            'online_monitoring' => $user->hasPermission('view-monitoring')
                ? MonitoringSession::where('status', 'active')->where('last_heartbeat_at', '>=', now()->subMinutes(3))->count()
                : 0,
            'due_renewals' => ($user->isAdmin() && Schema::hasTable('infrastructure_renewals'))
                ? InfrastructureRenewal::whereNotIn('status', ['cancelled', 'renewed'])
                    ->whereDate('expiry_date', '<=', now()->addDays(30)->toDateString())
                    ->count()
                : 0,
        ];

        $recentNotifs = $user->appNotifications()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $canScheduledReports = app(ReportService::class)->availableTo($user);

        $view->with(compact('navCounts', 'recentNotifs', 'canScheduledReports'));
    }
}
