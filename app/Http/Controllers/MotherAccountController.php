<?php

namespace App\Http\Controllers;

use App\Enums\MotherAccountStatus;
use App\Models\MotherAccount;
use App\Services\MotherAccountService;
use Illuminate\Http\Request;

class MotherAccountController extends Controller
{
    protected MotherAccountService $motherAccountService;

    public function __construct(MotherAccountService $motherAccountService)
    {
        $this->motherAccountService = $motherAccountService;
    }

    /**
     * Display all mother accounts
     */
    public function index(Request $request)
    {
        $query = MotherAccount::query()
            ->withCount(['accounts' => fn($q) => $q->whereNotIn('status', ['raw', 'expired', 'cooldown'])]);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mothers = $query->orderByRaw("
                CASE status 
                    WHEN 'active' THEN 1 
                    WHEN 'expiring' THEN 2 
                    WHEN 'expired' THEN 3 
                    WHEN 'banned' THEN 4 
                    WHEN 'archived' THEN 5 
                    ELSE 6 
                END
            ")
            ->orderBy('expires_at')
            ->paginate(20);

        $statuses = MotherAccountStatus::cases();

        return view('mother-accounts.index', compact('mothers', 'statuses'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('mother-accounts.create');
    }

    /**
     * Store new mother account
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $mother = $this->motherAccountService->create(
            $request->name,
            $request->notes
        );

        return redirect()->route('mothers.show', $mother)
            ->with('success', 'Mother account created successfully.');
    }

    /**
     * Show single mother account
     */
    public function show(MotherAccount $mother)
    {
        $mother->load([
            'accounts' => fn($q) => $q->whereNotIn('status', ['raw', 'cooldown'])
                ->with('currentBuyer')
                ->orderBy('plan_expires_at'),
            'transfersTo.account',
            'transfersFrom.account',
        ]);

        return view('mother-accounts.show', compact('mother'));
    }

    /**
     * Update mother account
     */
    public function update(Request $request, MotherAccount $mother)
    {
        if ($mother->status === MotherAccountStatus::ARCHIVED) {
            return back()->with('error', 'Cannot update archived mother account.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $mother->update([
            'name' => $request->name,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Mother account updated.');
    }

    /**
     * Ban mother account
     */
    public function ban(Request $request, MotherAccount $mother)
    {
        $request->validate([
            'reason' => ['nullable', 'string'],
        ]);

        try {
            $this->motherAccountService->ban($mother, $request->reason);
            return back()->with('success', 'Mother account banned. All active accounts marked for emergency transfer.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Archive mother account
     */
    public function archive(MotherAccount $mother)
    {
        try {
            $this->motherAccountService->archive($mother);
            return back()->with('success', 'Mother account archived.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete mother account
     */
    public function destroy(MotherAccount $mother)
    {
        // Check if mother account has accounts
        if ($mother->accounts()->exists()) {
            return back()->with('error', 'Cannot delete mother account with assigned accounts.');
        }

        $name = $mother->name;
        $mother->delete();

        return redirect()->route('mothers.index')
            ->with('success', "Mother account '{$name}' deleted successfully.");
    }
}
