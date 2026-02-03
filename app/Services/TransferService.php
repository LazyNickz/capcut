<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\TransferReason;
use App\Models\Account;
use App\Models\AccountStatusHistory;
use App\Models\AccountTransfer;
use App\Models\ActivityLog;
use App\Models\Admin;
use App\Models\MotherAccount;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransferService
{
    /**
     * Transfer an account to a new mother account
     */
    public function transfer(
        Account $account,
        MotherAccount $toMother,
        TransferReason $reason,
        ?string $notes = null
    ): Account {
        // Validate account status
        $validStatuses = [
            AccountStatus::ACTIVE,
            AccountStatus::TRANSFER_DUE,
            AccountStatus::EMERGENCY_TRANSFER,
        ];

        if (!in_array($account->status, $validStatuses)) {
            throw new \InvalidArgumentException('Account cannot be transferred in current status');
        }

        // Validate target mother
        if (!$toMother->canAcceptTransfers()) {
            throw new \InvalidArgumentException('Target mother account cannot accept transfers');
        }

        // Cannot transfer to same mother
        if ($account->mother_account_id === $toMother->id) {
            throw new \InvalidArgumentException('Account is already assigned to this mother');
        }

        return DB::transaction(function () use ($account, $toMother, $reason, $notes) {
            $fromMotherId = $account->mother_account_id;
            $oldStatus = $account->status;

            // Create transfer record
            AccountTransfer::create([
                'account_id' => $account->id,
                'from_mother_id' => $fromMotherId,
                'to_mother_id' => $toMother->id,
                'transfer_reason' => $reason->value,
                'transferred_at' => now(),
                'transferred_by' => auth()->guard('admin')->id(),
                'notes' => $notes,
                'created_at' => now(),
            ]);

            // Resume countdown if it was paused
            if ($account->countdown_paused_at) {
                $account->resumeCountdown();
            }

            // Recalculate transfer_due_at based on new mother
            $transferDueAt = null;
            if ($account->plan_expires_at && $account->plan_expires_at > $toMother->expires_at) {
                $transferDueAt = $toMother->expires_at->copy()->subHours(24);
            }

            // Update account
            $newStatus = AccountStatus::ACTIVE;

            $account->update([
                'mother_account_id' => $toMother->id,
                'status' => $newStatus,
                'transfer_due_at' => $transferDueAt,
            ]);

            // Log status change if changed
            if ($oldStatus !== $newStatus) {
                AccountStatusHistory::create([
                    'account_id' => $account->id,
                    'from_status' => $oldStatus->value,
                    'to_status' => $newStatus->value,
                    'changed_by' => auth()->guard('admin')->id(),
                    'reason' => "Transferred to {$toMother->name}",
                    'created_at' => now(),
                ]);
            }

            ActivityLog::log(
                'account.transferred',
                "Account {$account->email} transferred to mother {$toMother->name}",
                $account,
                ['mother_account_id' => $fromMotherId],
                ['mother_account_id' => $toMother->id]
            );

            return $account->fresh();
        });
    }

    /**
     * Get available mothers for transfer
     */
    public function getAvailableMothers(?Account $excludeFromMother = null): \Illuminate\Database\Eloquent\Collection
    {
        return MotherAccount::query()
            ->whereIn('status', ['active', 'expiring'])
            ->when($excludeFromMother, function ($query) use ($excludeFromMother) {
                $query->where('id', '!=', $excludeFromMother->mother_account_id);
            })
            ->get()
            ->filter(fn($mother) => $mother->hasFreeSlots())
            ->sortBy('expires_at');
    }

    /**
     * Bulk transfer accounts from one mother to another
     */
    public function bulkTransfer(
        array $accountIds,
        MotherAccount $toMother,
        TransferReason $reason,
        ?string $notes = null
    ): array {
        $transferred = [];
        $errors = [];

        foreach ($accountIds as $accountId) {
            try {
                $account = Account::findOrFail($accountId);
                $this->transfer($account, $toMother, $reason, $notes);
                $transferred[] = $account;
            } catch (\Exception $e) {
                $errors[] = [
                    'account_id' => $accountId,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return [
            'transferred' => $transferred,
            'errors' => $errors,
        ];
    }

    /**
     * Get accounts that need transfer due
     */
    public function getTransferDueAccounts(): \Illuminate\Database\Eloquent\Collection
    {
        return Account::query()
            ->whereIn('status', [AccountStatus::ACTIVE, AccountStatus::TRANSFER_DUE])
            ->whereNotNull('transfer_due_at')
            ->where('transfer_due_at', '<=', now())
            ->with('motherAccount')
            ->orderBy('transfer_due_at')
            ->get();
    }

    /**
     * Get accounts requiring emergency transfer
     */
    public function getEmergencyTransferAccounts(): \Illuminate\Database\Eloquent\Collection
    {
        return Account::query()
            ->where('status', AccountStatus::EMERGENCY_TRANSFER)
            ->with('motherAccount')
            ->get();
    }
}
