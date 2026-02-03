<?php

namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    /**
     * Display all buyers
     */
    public function index(Request $request)
    {
        $query = Buyer::query()
            ->withCount(['currentAccounts' => fn($q) => $q->whereIn('status', ['active', 'transfer_due'])]);

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $buyers = $query->orderBy('name')->paginate(20);

        return view('buyers.index', compact('buyers'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('buyers.create');
    }

    /**
     * Store new buyer
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_info' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $buyer = Buyer::create([
            'name' => $request->name,
            'contact_info' => $request->contact_info,
            'notes' => $request->notes,
        ]);

        ActivityLog::log(
            'buyer.created',
            "Buyer {$buyer->name} created",
            $buyer
        );

        return redirect()->route('buyers.show', $buyer)
            ->with('success', 'Buyer created successfully.');
    }

    /**
     * Show single buyer
     */
    public function show(Buyer $buyer)
    {
        $buyer->load([
            'currentAccounts' => fn($q) => $q->with('motherAccount'),
            'accountHistory' => fn($q) => $q->with('account')->orderBy('started_at', 'desc'),
        ]);

        return view('buyers.show', compact('buyer'));
    }

    /**
     * Show edit form
     */
    public function edit(Buyer $buyer)
    {
        return view('buyers.edit', compact('buyer'));
    }

    /**
     * Update buyer
     */
    public function update(Request $request, Buyer $buyer)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_info' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $buyer->update([
            'name' => $request->name,
            'contact_info' => $request->contact_info,
            'notes' => $request->notes,
        ]);

        ActivityLog::log(
            'buyer.updated',
            "Buyer {$buyer->name} updated",
            $buyer
        );

        return redirect()->route('buyers.show', $buyer)
            ->with('success', 'Buyer updated successfully.');
    }

    /**
     * Delete buyer
     */
    public function destroy(Buyer $buyer)
    {
        // Check if buyer has active accounts
        if ($buyer->currentAccounts()->exists()) {
            return back()->with('error', 'Cannot delete buyer with active accounts.');
        }

        $name = $buyer->name;
        $buyer->delete();

        ActivityLog::log(
            'buyer.deleted',
            "Buyer {$name} deleted",
            null
        );

        return redirect()->route('buyers.index')
            ->with('success', 'Buyer deleted successfully.');
    }
}
