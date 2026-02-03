<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\MotherAccountStatus;
use App\Enums\AlertType;
use App\Enums\AlertPriority;
use App\Models\Account;
use App\Models\Alert;
use App\Models\MotherAccount;
use Illuminate\Support\Facades\DB;

class AlertService
{
    /**
     * Generate alerts for transfer due accounts
     */
    public function generateTransferDueAlerts(): int
    {
        $count = 0;

        $accounts = Account::query()
            ->whereIn('status', [AccountStatus::ACTIVE, AccountStatus::TRANSFER_DUE])
            ->whereNotNull('transfer_due_at')
            ->where('transfer_due_at', '<=', now())
            ->get();

        foreach ($accounts as $account) {
            $existing = Alert::where('alertable_type', Account::class)
                ->where('alertable_id', $account->id)
                ->where('type', AlertType::TRANSFER_DUE)
                ->where('is_resolved', false)
                ->exists();

            if (!$existing) {
                Alert::create([
                    'type' => AlertType::TRANSFER_DUE,
                    'priority' => AlertPriority::HIGH,
                    'alertable_type' => Account::class,
                    'alertable_id' => $account->id,
                    'message' => "Account {$account->email} requires transfer - mother expiring",
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Generate alerts for emergency transfers
     */
    public function generateEmergencyTransferAlerts(): int
    {
        $count = 0;

        $accounts = Account::where('status', AccountStatus::EMERGENCY_TRANSFER)->get();

        foreach ($accounts as $account) {
            $existing = Alert::where('alertable_type', Account::class)
                ->where('alertable_id', $account->id)
                ->where('type', AlertType::EMERGENCY_TRANSFER)
                ->where('is_resolved', false)
                ->exists();

            if (!$existing) {
                Alert::create([
                    'type' => AlertType::EMERGENCY_TRANSFER,
                    'priority' => AlertPriority::CRITICAL,
                    'alertable_type' => Account::class,
                    'alertable_id' => $account->id,
                    'message' => "EMERGENCY: Account {$account->email} needs immediate transfer",
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Generate alerts for expiring mothers
     */
    public function generateMotherExpiringAlerts(): int
    {
        $count = 0;

        $mothers = MotherAccount::query()
            ->where('status', MotherAccountStatus::ACTIVE)
            ->where('expires_at', '<=', now()->addHours(24))
            ->where('expires_at', '>', now())
            ->get();

        foreach ($mothers as $mother) {
            // Update status to expiring
            if ($mother->status !== MotherAccountStatus::EXPIRING) {
                $mother->update(['status' => MotherAccountStatus::EXPIRING]);
            }

            $existing = Alert::where('alertable_type', MotherAccount::class)
                ->where('alertable_id', $mother->id)
                ->where('type', AlertType::MOTHER_EXPIRING)
                ->where('is_resolved', false)
                ->exists();

            if (!$existing) {
                Alert::create([
                    'type' => AlertType::MOTHER_EXPIRING,
                    'priority' => AlertPriority::MEDIUM,
                    'alertable_type' => MotherAccount::class,
                    'alertable_id' => $mother->id,
                    'message' => "Mother account {$mother->name} expiring in " . $mother->time_remaining,
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Generate alerts for expired accounts
     */
    public function generateAccountExpiredAlerts(): int
    {
        $count = 0;

        $accounts = Account::where('status', AccountStatus::EXPIRED)->get();

        foreach ($accounts as $account) {
            $existing = Alert::where('alertable_type', Account::class)
                ->where('alertable_id', $account->id)
                ->where('type', AlertType::ACCOUNT_EXPIRED)
                ->where('is_resolved', false)
                ->exists();

            if (!$existing) {
                Alert::create([
                    'type' => AlertType::ACCOUNT_EXPIRED,
                    'priority' => AlertPriority::HIGH,
                    'alertable_type' => Account::class,
                    'alertable_id' => $account->id,
                    'message' => "Account {$account->email} expired - needs removal from mother",
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Generate all alerts
     */
    public function generateAllAlerts(): array
    {
        return [
            'emergency_transfer' => $this->generateEmergencyTransferAlerts(),
            'transfer_due' => $this->generateTransferDueAlerts(),
            'mother_expiring' => $this->generateMotherExpiringAlerts(),
            'account_expired' => $this->generateAccountExpiredAlerts(),
        ];
    }

    /**
     * Escalate unresolved alerts older than 24 hours
     */
    public function escalateOldAlerts(): int
    {
        return Alert::query()
            ->where('is_resolved', false)
            ->where('escalated', false)
            ->where('created_at', '<', now()->subHours(24))
            ->update([
                'escalated' => true,
                'escalated_at' => now(),
            ]);
    }

    /**
     * Auto-resolve alerts when conditions are met
     */
    public function autoResolveAlerts(): int
    {
        $resolved = 0;

        // Resolve transfer_due alerts when account is transferred
        $transferDueAlerts = Alert::query()
            ->where('type', AlertType::TRANSFER_DUE)
            ->where('is_resolved', false)
            ->where('alertable_type', Account::class)
            ->get();

        foreach ($transferDueAlerts as $alert) {
            $account = Account::find($alert->alertable_id);
            if ($account && $account->status === AccountStatus::ACTIVE && !$account->isTransferDue()) {
                $alert->update([
                    'is_resolved' => true,
                    'resolved_at' => now(),
                ]);
                $resolved++;
            }
        }

        // Resolve emergency_transfer alerts when account is transferred
        $emergencyAlerts = Alert::query()
            ->where('type', AlertType::EMERGENCY_TRANSFER)
            ->where('is_resolved', false)
            ->where('alertable_type', Account::class)
            ->get();

        foreach ($emergencyAlerts as $alert) {
            $account = Account::find($alert->alertable_id);
            if ($account && $account->status === AccountStatus::ACTIVE) {
                $alert->update([
                    'is_resolved' => true,
                    'resolved_at' => now(),
                ]);
                $resolved++;
            }
        }

        // Resolve expired alerts when account is moved to cooldown
        $expiredAlerts = Alert::query()
            ->where('type', AlertType::ACCOUNT_EXPIRED)
            ->where('is_resolved', false)
            ->where('alertable_type', Account::class)
            ->get();

        foreach ($expiredAlerts as $alert) {
            $account = Account::find($alert->alertable_id);
            if ($account && $account->status === AccountStatus::COOLDOWN) {
                $alert->update([
                    'is_resolved' => true,
                    'resolved_at' => now(),
                ]);
                $resolved++;
            }
        }

        return $resolved;
    }

    /**
     * Get dashboard alerts summary
     */
    public function getDashboardAlerts(): array
    {
        $alerts = Alert::query()
            ->where('is_resolved', false)
            ->with('alertable')
            ->orderByPriority()
            ->orderBy('created_at')
            ->get();

        return [
            'critical' => $alerts->where('priority', AlertPriority::CRITICAL),
            'high' => $alerts->where('priority', AlertPriority::HIGH),
            'medium' => $alerts->where('priority', AlertPriority::MEDIUM),
            'low' => $alerts->where('priority', AlertPriority::LOW),
            'total' => $alerts->count(),
            'escalated' => $alerts->where('escalated', true)->count(),
        ];
    }
}
