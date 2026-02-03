<?php

namespace App\Http\Controllers;

use App\Enums\AccountStatus;
use App\Enums\MotherAccountStatus;
use App\Models\Account;
use App\Models\Alert;
use App\Models\MotherAccount;
use App\Services\AlertService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected AlertService $alertService;

    public function __construct(AlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    /**
     * Show the dashboard
     */
    public function index()
    {
        // Generate any new alerts
        $this->alertService->generateAllAlerts();
        $this->alertService->autoResolveAlerts();

        // Get alerts summary
        $alerts = $this->alertService->getDashboardAlerts();

        // Emergency transfer accounts
        $emergencyTransferAccounts = Account::query()
            ->where('status', AccountStatus::EMERGENCY_TRANSFER)
            ->with(['motherAccount', 'currentBuyer'])
            ->get();

        // Transfer due today
        $transferDueAccounts = Account::query()
            ->where('status', AccountStatus::TRANSFER_DUE)
            ->with(['motherAccount', 'currentBuyer'])
            ->orderBy('transfer_due_at')
            ->get();

        // Expired accounts (need TikTok removal)
        $expiredAccounts = Account::query()
            ->where('status', AccountStatus::EXPIRED)
            ->with(['motherAccount'])
            ->get();

        // Mothers expiring soon
        $expiringMothers = MotherAccount::query()
            ->where('status', MotherAccountStatus::EXPIRING)
            ->withCount(['accounts' => fn($q) => $q->whereNotIn('status', ['raw', 'expired', 'cooldown'])])
            ->orderBy('expires_at')
            ->get();

        // Raw inventory count
        $rawCount = Account::where('status', AccountStatus::RAW)->count();

        // Active accounts count
        $activeCount = Account::whereIn('status', [
            AccountStatus::ACTIVE,
            AccountStatus::TRANSFER_DUE,
        ])->count();

        // Cooldown count
        $cooldownCount = Account::where('status', AccountStatus::COOLDOWN)->count();

        // Active mothers count
        $activeMothersCount = MotherAccount::whereIn('status', [
            MotherAccountStatus::ACTIVE,
            MotherAccountStatus::EXPIRING,
        ])->count();

        return view('dashboard.index', compact(
            'alerts',
            'emergencyTransferAccounts',
            'transferDueAccounts',
            'expiredAccounts',
            'expiringMothers',
            'rawCount',
            'activeCount',
            'cooldownCount',
            'activeMothersCount'
        ));
    }

    /**
     * Get daily task list
     */
    public function tasks()
    {
        $alerts = Alert::query()
            ->where('is_resolved', false)
            ->with('alertable')
            ->orderByPriority()
            ->orderBy('created_at')
            ->get();

        return view('dashboard.tasks', compact('alerts'));
    }
}
