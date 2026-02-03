<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\MotherAccountStatus;
use App\Models\Account;
use App\Models\AccountStatusHistory;
use App\Models\ActivityLog;
use App\Models\MotherAccount;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MotherAccountService
{
    protected AccountStateService $accountStateService;

    public function __construct(AccountStateService $accountStateService)
    {
        $this->accountStateService = $accountStateService;
    }

    /**
     * Create a new mother account
     */
    public function create(string $name, ?string $notes = null): MotherAccount
    {
        $mother = MotherAccount::create([
            'name' => $name,
            'status' => MotherAccountStatus::ACTIVE,
            'expires_at' => Carbon::now()->addDays(7),
            'notes' => $notes,
        ]);

        ActivityLog::log(
            'mother.created',
            "Mother account {$name} created",
            $mother
        );

        return $mother;
    }

    /**
     * Ban a mother account and mark all child accounts for emergency transfer
     */
    public function ban(MotherAccount $mother, ?string $reason = null): MotherAccount
    {
        if ($mother->status === MotherAccountStatus::BANNED) {
            throw new \InvalidArgumentException('Mother account is already banned');
        }

        return DB::transaction(function () use ($mother, $reason) {
            // Ban the mother
            $mother->ban($reason);

            // Mark all active children for emergency transfer
            $accounts = $mother->accounts()
                ->whereIn('status', [AccountStatus::ACTIVE, AccountStatus::TRANSFER_DUE])
                ->get();

            foreach ($accounts as $account) {
                $this->accountStateService->markEmergencyTransfer($account);
            }

            ActivityLog::log(
                'mother.banned',
                "Mother account {$mother->name} banned" . ($reason ? ": {$reason}" : '') .
                ". {$accounts->count()} accounts marked for emergency transfer.",
                $mother
            );

            return $mother->fresh();
        });
    }

    /**
     * Check and update mother account statuses
     */
    public function checkStatuses(): array
    {
        $updated = [
            'expired' => 0,
            'expiring' => 0,
        ];

        // Mark expired mothers
        $expired = MotherAccount::query()
            ->whereIn('status', [MotherAccountStatus::ACTIVE, MotherAccountStatus::EXPIRING])
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($expired as $mother) {
            $mother->update(['status' => MotherAccountStatus::EXPIRED]);
            $updated['expired']++;

            ActivityLog::log(
                'mother.expired',
                "Mother account {$mother->name} expired",
                $mother
            );
        }

        // Mark expiring mothers (within 24 hours)
        $expiring = MotherAccount::query()
            ->where('status', MotherAccountStatus::ACTIVE)
            ->where('expires_at', '<=', now()->addHours(24))
            ->where('expires_at', '>', now())
            ->get();

        foreach ($expiring as $mother) {
            $mother->update(['status' => MotherAccountStatus::EXPIRING]);
            $updated['expiring']++;
        }

        return $updated;
    }

    /**
     * Archive a mother account
     */
    public function archive(MotherAccount $mother): MotherAccount
    {
        if ($mother->status === MotherAccountStatus::ARCHIVED) {
            throw new \InvalidArgumentException('Mother account is already archived');
        }

        // Check if all accounts are removed
        $activeAccounts = $mother->accounts()
            ->whereNotIn('status', [AccountStatus::RAW, AccountStatus::COOLDOWN])
            ->count();

        if ($activeAccounts > 0) {
            throw new \InvalidArgumentException('Cannot archive mother with active accounts');
        }

        $mother->archive();

        ActivityLog::log(
            'mother.archived',
            "Mother account {$mother->name} archived",
            $mother
        );

        return $mother->fresh();
    }

    /**
     * Get mothers with their account counts
     */
    public function getMothersWithStats(): \Illuminate\Database\Eloquent\Collection
    {
        return MotherAccount::query()
            ->withCount([
                'accounts' => function ($query) {
                    $query->whereNotIn('status', ['raw', 'expired', 'cooldown']);
                }
            ])
            ->orderByRaw("FIELD(status, 'active', 'expiring', 'expired', 'banned', 'archived')")
            ->orderBy('expires_at')
            ->get();
    }

    /**
     * Get active mothers for selection
     */
    public function getActiveMothers(): \Illuminate\Database\Eloquent\Collection
    {
        return MotherAccount::query()
            ->whereIn('status', [MotherAccountStatus::ACTIVE, MotherAccountStatus::EXPIRING])
            ->orderBy('expires_at')
            ->get()
            ->filter(fn($m) => $m->hasFreeSlots());
    }
}
