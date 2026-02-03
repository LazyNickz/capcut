<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\PlanType;
use App\Enums\TransferReason;
use App\Models\Account;
use App\Models\AccountStatusHistory;
use App\Models\AccountBuyerHistory;
use App\Models\ActivityLog;
use App\Models\Admin;
use App\Models\Buyer;
use App\Models\MotherAccount;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AccountStateService
{
    /**
     * Activate a raw account with a plan and mother account
     */
    public function activate(
        Account $account,
        PlanType $planType,
        MotherAccount $motherAccount,
        ?Buyer $buyer = null,
        ?string $orderId = null,
        ?string $receiptReference = null
    ): Account {
        if ($account->status !== AccountStatus::RAW) {
            throw new \InvalidArgumentException('Only RAW accounts can be activated');
        }

        if (!$motherAccount->hasFreeSlots()) {
            throw new \InvalidArgumentException('Mother account has no free slots');
        }

        if (!$motherAccount->status->isUsable()) {
            throw new \InvalidArgumentException('Mother account is not usable');
        }

        return DB::transaction(function () use ($account, $planType, $motherAccount, $buyer, $orderId, $receiptReference) {
            $now = Carbon::now();
            $planExpiresAt = $now->copy()->addDays($planType->days());

            // Calculate transfer_due based on mother expiry
            $transferDueAt = null;
            if ($planExpiresAt > $motherAccount->expires_at) {
                // Need to transfer before mother expires
                $transferDueAt = $motherAccount->expires_at->copy()->subHours(24);
            }

            $oldStatus = $account->status;

            $account->update([
                'status' => AccountStatus::ACTIVE,
                'plan_type' => $planType,
                'plan_activated_at' => $now,
                'plan_expires_at' => $planExpiresAt,
                'transfer_due_at' => $transferDueAt,
                'mother_account_id' => $motherAccount->id,
                'current_buyer_id' => $buyer?->id,
            ]);

            // Log status change
            AccountStatusHistory::create([
                'account_id' => $account->id,
                'from_status' => $oldStatus->value,
                'to_status' => AccountStatus::ACTIVE->value,
                'changed_by' => auth()->guard('admin')->id(),
                'reason' => "Activated with {$planType->label()} plan",
                'created_at' => $now,
            ]);

            // Create buyer history if buyer assigned
            if ($buyer) {
                AccountBuyerHistory::create([
                    'account_id' => $account->id,
                    'buyer_id' => $buyer->id,
                    'order_id' => $orderId,
                    'receipt_reference' => $receiptReference,
                    'plan_type' => $planType,
                    'started_at' => $now,
                    'created_at' => $now,
                ]);
            }

            // Log activity
            ActivityLog::log(
                'account.activated',
                "Account {$account->email} activated with {$planType->label()} plan",
                $account,
                ['status' => $oldStatus->value],
                ['status' => AccountStatus::ACTIVE->value, 'plan_type' => $planType->value]
            );

            return $account->fresh();
        });
    }

    /**
     * Mark account as expired
     */
    public function expire(Account $account): Account
    {
        if (!in_array($account->status, [AccountStatus::ACTIVE, AccountStatus::TRANSFER_DUE])) {
            throw new \InvalidArgumentException('Only ACTIVE or TRANSFER_DUE accounts can be expired');
        }

        return DB::transaction(function () use ($account) {
            $oldStatus = $account->status;

            $account->update([
                'status' => AccountStatus::EXPIRED,
            ]);

            // End current buyer history
            if ($account->current_buyer_id) {
                AccountBuyerHistory::where('account_id', $account->id)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => now()]);
            }

            AccountStatusHistory::create([
                'account_id' => $account->id,
                'from_status' => $oldStatus->value,
                'to_status' => AccountStatus::EXPIRED->value,
                'changed_by' => auth()->guard('admin')->id(),
                'reason' => 'Plan expired',
                'created_at' => now(),
            ]);

            ActivityLog::log(
                'account.expired',
                "Account {$account->email} expired",
                $account
            );

            return $account->fresh();
        });
    }

    /**
     * Move account to cooldown
     */
    public function moveToCooldown(Account $account): Account
    {
        if ($account->status !== AccountStatus::EXPIRED) {
            throw new \InvalidArgumentException('Only EXPIRED accounts can be moved to cooldown');
        }

        return DB::transaction(function () use ($account) {
            $account->update([
                'status' => AccountStatus::COOLDOWN,
                'mother_account_id' => null,
                'current_buyer_id' => null,
            ]);

            AccountStatusHistory::create([
                'account_id' => $account->id,
                'from_status' => AccountStatus::EXPIRED->value,
                'to_status' => AccountStatus::COOLDOWN->value,
                'changed_by' => auth()->guard('admin')->id(),
                'reason' => 'Moved to cooldown',
                'created_at' => now(),
            ]);

            ActivityLog::log(
                'account.cooldown',
                "Account {$account->email} moved to cooldown",
                $account
            );

            return $account->fresh();
        });
    }

    /**
     * Return account to raw state
     */
    public function returnToRaw(Account $account): Account
    {
        if (!in_array($account->status, [AccountStatus::COOLDOWN, AccountStatus::BANNED])) {
            throw new \InvalidArgumentException('Only COOLDOWN or BANNED accounts can return to raw');
        }

        return DB::transaction(function () use ($account) {
            $oldStatus = $account->status;

            $account->update([
                'status' => AccountStatus::RAW,
                'plan_type' => null,
                'plan_activated_at' => null,
                'plan_expires_at' => null,
                'transfer_due_at' => null,
                'countdown_paused_at' => null,
                'mother_account_id' => null,
                'current_buyer_id' => null,
            ]);

            AccountStatusHistory::create([
                'account_id' => $account->id,
                'from_status' => $oldStatus->value,
                'to_status' => AccountStatus::RAW->value,
                'changed_by' => auth()->guard('admin')->id(),
                'reason' => 'Returned to raw inventory',
                'created_at' => now(),
            ]);

            ActivityLog::log(
                'account.returned_to_raw',
                "Account {$account->email} returned to raw inventory",
                $account
            );

            return $account->fresh();
        });
    }

    /**
     * Extend an account in cooldown
     */
    public function extend(
        Account $account,
        PlanType $planType,
        MotherAccount $motherAccount,
        ?Buyer $buyer = null,
        ?string $orderId = null,
        ?string $receiptReference = null
    ): Account {
        if ($account->status !== AccountStatus::COOLDOWN) {
            throw new \InvalidArgumentException('Only COOLDOWN accounts can be extended');
        }

        // Use activate logic but note it's an extension
        return DB::transaction(function () use ($account, $planType, $motherAccount, $buyer, $orderId, $receiptReference) {
            $now = Carbon::now();
            $planExpiresAt = $now->copy()->addDays($planType->days());

            $transferDueAt = null;
            if ($planExpiresAt > $motherAccount->expires_at) {
                $transferDueAt = $motherAccount->expires_at->copy()->subHours(24);
            }

            $account->update([
                'status' => AccountStatus::ACTIVE,
                'plan_type' => $planType,
                'plan_activated_at' => $now,
                'plan_expires_at' => $planExpiresAt,
                'transfer_due_at' => $transferDueAt,
                'mother_account_id' => $motherAccount->id,
                'current_buyer_id' => $buyer?->id,
            ]);

            AccountStatusHistory::create([
                'account_id' => $account->id,
                'from_status' => AccountStatus::COOLDOWN->value,
                'to_status' => AccountStatus::ACTIVE->value,
                'changed_by' => auth()->guard('admin')->id(),
                'reason' => "Extended with {$planType->label()} plan",
                'created_at' => $now,
            ]);

            if ($buyer) {
                AccountBuyerHistory::create([
                    'account_id' => $account->id,
                    'buyer_id' => $buyer->id,
                    'order_id' => $orderId,
                    'receipt_reference' => $receiptReference,
                    'plan_type' => $planType,
                    'started_at' => $now,
                    'created_at' => $now,
                ]);
            }

            ActivityLog::log(
                'account.extended',
                "Account {$account->email} extended with {$planType->label()} plan",
                $account
            );

            return $account->fresh();
        });
    }

    /**
     * Ban an account
     */
    public function ban(Account $account, ?string $reason = null): Account
    {
        if ($account->status === AccountStatus::BANNED) {
            throw new \InvalidArgumentException('Account is already banned');
        }

        return DB::transaction(function () use ($account, $reason) {
            $oldStatus = $account->status;

            $account->update([
                'status' => AccountStatus::BANNED,
            ]);

            $account->pauseCountdown();

            AccountStatusHistory::create([
                'account_id' => $account->id,
                'from_status' => $oldStatus->value,
                'to_status' => AccountStatus::BANNED->value,
                'changed_by' => auth()->guard('admin')->id(),
                'reason' => $reason ?? 'Account banned',
                'created_at' => now(),
            ]);

            ActivityLog::log(
                'account.banned',
                "Account {$account->email} banned" . ($reason ? ": {$reason}" : ''),
                $account
            );

            return $account->fresh();
        });
    }

    /**
     * Mark account for emergency transfer (when mother is banned)
     */
    public function markEmergencyTransfer(Account $account): Account
    {
        if (!in_array($account->status, [AccountStatus::ACTIVE, AccountStatus::TRANSFER_DUE])) {
            throw new \InvalidArgumentException('Only ACTIVE or TRANSFER_DUE accounts can be marked for emergency transfer');
        }

        return DB::transaction(function () use ($account) {
            $oldStatus = $account->status;

            $account->update([
                'status' => AccountStatus::EMERGENCY_TRANSFER,
            ]);

            $account->pauseCountdown();

            AccountStatusHistory::create([
                'account_id' => $account->id,
                'from_status' => $oldStatus->value,
                'to_status' => AccountStatus::EMERGENCY_TRANSFER->value,
                'changed_by' => auth()->guard('admin')->id(),
                'reason' => 'Mother account banned - emergency transfer required',
                'created_at' => now(),
            ]);

            ActivityLog::log(
                'account.emergency_transfer',
                "Account {$account->email} marked for emergency transfer",
                $account
            );

            return $account->fresh();
        });
    }

    /**
     * Mark account as transfer due
     */
    public function markTransferDue(Account $account): Account
    {
        if ($account->status !== AccountStatus::ACTIVE) {
            throw new \InvalidArgumentException('Only ACTIVE accounts can be marked as transfer due');
        }

        return DB::transaction(function () use ($account) {
            $account->update([
                'status' => AccountStatus::TRANSFER_DUE,
            ]);

            AccountStatusHistory::create([
                'account_id' => $account->id,
                'from_status' => AccountStatus::ACTIVE->value,
                'to_status' => AccountStatus::TRANSFER_DUE->value,
                'changed_by' => null, // System action
                'reason' => 'Transfer due - mother account expiring',
                'created_at' => now(),
            ]);

            return $account->fresh();
        });
    }

    /**
     * Import raw accounts from bulk data
     */
    public function importRaw(array $accountsData): array
    {
        $imported = [];
        $errors = [];

        DB::transaction(function () use ($accountsData, &$imported, &$errors) {
            foreach ($accountsData as $index => $data) {
                try {
                    $account = Account::create([
                        'email' => trim($data['email']),
                        'password' => trim($data['password']),
                        'tiktok_id' => trim($data['tiktok_id']),
                        'status' => AccountStatus::RAW,
                        'imported_at' => now(),
                    ]);

                    AccountStatusHistory::create([
                        'account_id' => $account->id,
                        'from_status' => null,
                        'to_status' => AccountStatus::RAW->value,
                        'changed_by' => auth()->guard('admin')->id(),
                        'reason' => 'Imported as raw account',
                        'created_at' => now(),
                    ]);

                    $imported[] = $account;
                } catch (\Exception $e) {
                    $errors[] = [
                        'line' => $index + 1,
                        'email' => $data['email'] ?? 'unknown',
                        'error' => $e->getMessage(),
                    ];
                }
            }
        });

        if (count($imported) > 0) {
            ActivityLog::log(
                'accounts.imported',
                "Imported " . count($imported) . " raw accounts",
                null,
                null,
                ['count' => count($imported)]
            );
        }

        return [
            'imported' => $imported,
            'errors' => $errors,
        ];
    }
}
