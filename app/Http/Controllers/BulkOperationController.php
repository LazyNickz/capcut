<?php

namespace App\Http\Controllers;

use App\Enums\AccountStatus;
use App\Enums\TransferReason;
use App\Models\Account;
use App\Models\MotherAccount;
use App\Services\AccountStateService;
use App\Services\TransferService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BulkOperationController extends Controller
{
    protected AccountStateService $accountStateService;
    protected TransferService $transferService;

    public function __construct(
        AccountStateService $accountStateService,
        TransferService $transferService
    ) {
        $this->accountStateService = $accountStateService;
        $this->transferService = $transferService;
    }

    /**
     * Show bulk operations page
     */
    public function index()
    {
        $transferDueAccounts = Account::query()
            ->whereIn('status', [AccountStatus::TRANSFER_DUE, AccountStatus::EMERGENCY_TRANSFER])
            ->with(['motherAccount', 'currentBuyer'])
            ->get();

        $expiredAccounts = Account::query()
            ->where('status', AccountStatus::EXPIRED)
            ->with('motherAccount')
            ->get();

        $availableMothers = MotherAccount::query()
            ->whereIn('status', ['active', 'expiring'])
            ->get()
            ->filter(fn($m) => $m->hasFreeSlots());

        return view('bulk.index', compact(
            'transferDueAccounts',
            'expiredAccounts',
            'availableMothers'
        ));
    }

    /**
     * Bulk transfer accounts
     */
    public function bulkTransfer(Request $request)
    {
        $request->validate([
            'account_ids' => ['required', 'array'],
            'account_ids.*' => ['exists:accounts,id'],
            'mother_account_id' => ['required', 'exists:mother_accounts,id'],
            'transfer_reason' => ['required', Rule::enum(TransferReason::class)],
        ]);

        $motherAccount = MotherAccount::findOrFail($request->mother_account_id);
        $reason = TransferReason::from($request->transfer_reason);

        $result = $this->transferService->bulkTransfer(
            $request->account_ids,
            $motherAccount,
            $reason
        );

        $message = "Transferred " . count($result['transferred']) . " accounts.";
        if (!empty($result['errors'])) {
            $message .= " " . count($result['errors']) . " errors occurred.";
        }

        return back()->with('success', $message)
            ->with('bulk_errors', $result['errors']);
    }

    /**
     * Bulk mark as expired
     */
    public function bulkExpire(Request $request)
    {
        $request->validate([
            'account_ids' => ['required', 'array'],
            'account_ids.*' => ['exists:accounts,id'],
        ]);

        $expired = [];
        $errors = [];

        foreach ($request->account_ids as $accountId) {
            try {
                $account = Account::findOrFail($accountId);
                $this->accountStateService->expire($account);
                $expired[] = $account;
            } catch (\Exception $e) {
                $errors[] = [
                    'account_id' => $accountId,
                    'error' => $e->getMessage(),
                ];
            }
        }

        $message = "Marked " . count($expired) . " accounts as expired.";
        if (!empty($errors)) {
            $message .= " " . count($errors) . " errors occurred.";
        }

        return back()->with('success', $message)
            ->with('bulk_errors', $errors);
    }

    /**
     * Bulk move to cooldown
     */
    public function bulkCooldown(Request $request)
    {
        $request->validate([
            'account_ids' => ['required', 'array'],
            'account_ids.*' => ['exists:accounts,id'],
        ]);

        $cooledDown = [];
        $errors = [];

        foreach ($request->account_ids as $accountId) {
            try {
                $account = Account::findOrFail($accountId);
                $this->accountStateService->moveToCooldown($account);
                $cooledDown[] = $account;
            } catch (\Exception $e) {
                $errors[] = [
                    'account_id' => $accountId,
                    'error' => $e->getMessage(),
                ];
            }
        }

        $message = "Moved " . count($cooledDown) . " accounts to cooldown.";
        if (!empty($errors)) {
            $message .= " " . count($errors) . " errors occurred.";
        }

        return back()->with('success', $message)
            ->with('bulk_errors', $errors);
    }

    /**
     * Generate TikTok removal checklist
     */
    public function removalChecklist(Request $request)
    {
        $request->validate([
            'account_ids' => ['required', 'array'],
            'account_ids.*' => ['exists:accounts,id'],
        ]);

        $accounts = Account::whereIn('id', $request->account_ids)->get();

        return view('bulk.checklist', compact('accounts'));
    }
}
