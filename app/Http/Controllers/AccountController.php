<?php

namespace App\Http\Controllers;

use App\Enums\AccountStatus;
use App\Enums\PlanType;
use App\Enums\TransferReason;
use App\Models\Account;
use App\Models\ActivityLog;
use App\Models\Buyer;
use App\Models\MotherAccount;
use App\Services\AccountStateService;
use App\Services\TransferService;
use App\Services\MotherAccountService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    protected AccountStateService $accountStateService;
    protected TransferService $transferService;
    protected MotherAccountService $motherAccountService;

    public function __construct(
        AccountStateService $accountStateService,
        TransferService $transferService,
        MotherAccountService $motherAccountService
    ) {
        $this->accountStateService = $accountStateService;
        $this->transferService = $transferService;
        $this->motherAccountService = $motherAccountService;
    }

    /**
     * Display all accounts with filtering
     */
    public function index(Request $request)
    {
        $query = Account::query()
            ->with(['motherAccount', 'currentBuyer']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by mother
        if ($request->filled('mother_id')) {
            $query->where('mother_account_id', $request->mother_id);
        }

        // Search by email or tiktok_id
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('tiktok_id', 'like', "%{$search}%");
            });
        }

        $accounts = $query->orderByRaw("
                CASE status 
                    WHEN 'emergency_transfer' THEN 1 
                    WHEN 'transfer_due' THEN 2 
                    WHEN 'expired' THEN 3 
                    WHEN 'active' THEN 4 
                    WHEN 'cooldown' THEN 5 
                    WHEN 'banned' THEN 6 
                    WHEN 'raw' THEN 7 
                    ELSE 8 
                END
            ")
            ->orderBy('plan_expires_at')
            ->paginate(20);

        $statuses = AccountStatus::cases();
        $mothers = MotherAccount::whereIn('status', ['active', 'expiring'])->get();

        return view('accounts.index', compact('accounts', 'statuses', 'mothers'));
    }

    /**
     * Show single account details
     */
    public function show(Account $account)
    {
        $account->load([
            'motherAccount',
            'currentBuyer',
            'buyerHistory.buyer',
            'transfers.fromMother',
            'transfers.toMother',
            'transfers.transferredBy',
            'statusHistory.admin',
        ]);

        return view('accounts.show', compact('account'));
    }

    /**
     * Show import form
     */
    public function importForm()
    {
        return view('accounts.import');
    }

    /**
     * Handle bulk import
     */
    public function import(Request $request)
    {
        $request->validate([
            'accounts_data' => ['required', 'string'],
        ]);

        $lines = array_filter(explode("\n", trim($request->accounts_data)));
        $accountsData = [];

        foreach ($lines as $line) {
            $parts = preg_split('/[\t|,]/', trim($line));
            if (count($parts) >= 3) {
                $accountsData[] = [
                    'email' => $parts[0],
                    'password' => $parts[1],
                    'tiktok_id' => $parts[2],
                ];
            }
        }

        if (empty($accountsData)) {
            return back()->with('error', 'No valid accounts found in input.');
        }

        $result = $this->accountStateService->importRaw($accountsData);

        $message = "Imported " . count($result['imported']) . " accounts.";
        if (!empty($result['errors'])) {
            $message .= " " . count($result['errors']) . " errors occurred.";
        }

        return redirect()->route('accounts.index', ['status' => 'raw'])
            ->with('success', $message)
            ->with('import_errors', $result['errors']);
    }

    /**
     * Show activation form
     */
    public function activateForm(Account $account)
    {
        if ($account->status !== AccountStatus::RAW) {
            return back()->with('error', 'Only raw accounts can be activated.');
        }

        $mothers = $this->motherAccountService->getActiveMothers();
        $planTypes = PlanType::cases();
        $buyers = Buyer::orderBy('name')->get();

        return view('accounts.activate', compact('account', 'mothers', 'planTypes', 'buyers'));
    }

    /**
     * Activate account
     */
    public function activate(Request $request, Account $account)
    {
        $request->validate([
            'plan_type' => ['required', Rule::enum(PlanType::class)],
            'mother_account_id' => ['required', 'exists:mother_accounts,id'],
            'buyer_id' => ['nullable', 'exists:buyers,id'],
            'order_id' => ['nullable', 'string', 'max:255'],
            'receipt_reference' => ['nullable', 'string'],
        ]);

        try {
            $motherAccount = MotherAccount::findOrFail($request->mother_account_id);
            $buyer = $request->buyer_id ? Buyer::find($request->buyer_id) : null;
            $planType = PlanType::from($request->plan_type);

            $this->accountStateService->activate(
                $account,
                $planType,
                $motherAccount,
                $buyer,
                $request->order_id,
                $request->receipt_reference
            );

            return redirect()->route('accounts.show', $account)
                ->with('success', 'Account activated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show transfer form
     */
    public function transferForm(Account $account)
    {
        if (!in_array($account->status, [AccountStatus::ACTIVE, AccountStatus::TRANSFER_DUE, AccountStatus::EMERGENCY_TRANSFER])) {
            return back()->with('error', 'Account cannot be transferred in current status.');
        }

        $availableMothers = $this->transferService->getAvailableMothers($account);

        return view('accounts.transfer', compact('account', 'availableMothers'));
    }

    /**
     * Transfer account to new mother
     */
    public function transfer(Request $request, Account $account)
    {
        $request->validate([
            'mother_account_id' => ['required', 'exists:mother_accounts,id'],
            'transfer_reason' => ['required', Rule::enum(TransferReason::class)],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $motherAccount = MotherAccount::findOrFail($request->mother_account_id);
            $reason = TransferReason::from($request->transfer_reason);

            $this->transferService->transfer(
                $account,
                $motherAccount,
                $reason,
                $request->notes
            );

            return redirect()->route('accounts.show', $account)
                ->with('success', 'Account transferred successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Mark account as expired
     */
    public function expire(Account $account)
    {
        try {
            $this->accountStateService->expire($account);
            return back()->with('success', 'Account marked as expired.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Move to cooldown
     */
    public function cooldown(Account $account)
    {
        try {
            $this->accountStateService->moveToCooldown($account);
            return back()->with('success', 'Account moved to cooldown.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Return to raw
     */
    public function returnToRaw(Account $account)
    {
        try {
            $this->accountStateService->returnToRaw($account);
            return back()->with('success', 'Account returned to raw inventory.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show extend form
     */
    public function extendForm(Account $account)
    {
        if ($account->status !== AccountStatus::COOLDOWN) {
            return back()->with('error', 'Only cooldown accounts can be extended.');
        }

        $mothers = $this->motherAccountService->getActiveMothers();
        $planTypes = PlanType::cases();
        $buyers = Buyer::orderBy('name')->get();

        return view('accounts.extend', compact('account', 'mothers', 'planTypes', 'buyers'));
    }

    /**
     * Extend account
     */
    public function extend(Request $request, Account $account)
    {
        $request->validate([
            'plan_type' => ['required', Rule::enum(PlanType::class)],
            'mother_account_id' => ['required', 'exists:mother_accounts,id'],
            'buyer_id' => ['nullable', 'exists:buyers,id'],
            'order_id' => ['nullable', 'string', 'max:255'],
            'receipt_reference' => ['nullable', 'string'],
        ]);

        try {
            $motherAccount = MotherAccount::findOrFail($request->mother_account_id);
            $buyer = $request->buyer_id ? Buyer::find($request->buyer_id) : null;
            $planType = PlanType::from($request->plan_type);

            $this->accountStateService->extend(
                $account,
                $planType,
                $motherAccount,
                $buyer,
                $request->order_id,
                $request->receipt_reference
            );

            return redirect()->route('accounts.show', $account)
                ->with('success', 'Account extended successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Ban account
     */
    public function ban(Request $request, Account $account)
    {
        $request->validate([
            'reason' => ['nullable', 'string'],
        ]);

        try {
            $this->accountStateService->ban($account, $request->reason);
            return back()->with('success', 'Account banned.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete account
     */
    public function destroy(Account $account)
    {
        // Prevent deletion of active accounts unless user understands?
        // Actually, let's allow it but maybe with a warning in UI
        $email = $account->email;
        $account->delete();

        ActivityLog::log(
            'account.deleted',
            "Account {$email} deleted",
            null
        );

        return redirect()->route('accounts.index')
            ->with('success', "Account {$email} deleted successfully.");
    }
}
