<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Services\AlertService;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    protected AlertService $alertService;

    public function __construct(AlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    /**
     * Display all alerts
     */
    public function index(Request $request)
    {
        $query = Alert::query()
            ->with('alertable');

        if ($request->filled('resolved')) {
            $query->where('is_resolved', $request->boolean('resolved'));
        } else {
            // Default to showing unresolved
            $query->where('is_resolved', false);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $alerts = $query->orderByPriority()
            ->orderBy('created_at')
            ->paginate(20);

        return view('alerts.index', compact('alerts'));
    }

    /**
     * Resolve an alert
     */
    public function resolve(Alert $alert)
    {
        $alert->resolve(auth()->guard('admin')->user());
        return back()->with('success', 'Alert resolved.');
    }

    /**
     * Resolve multiple alerts
     */
    public function bulkResolve(Request $request)
    {
        $request->validate([
            'alert_ids' => ['required', 'array'],
            'alert_ids.*' => ['exists:alerts,id'],
        ]);

        $admin = auth()->guard('admin')->user();
        $count = 0;

        foreach ($request->alert_ids as $alertId) {
            $alert = Alert::find($alertId);
            if ($alert && !$alert->is_resolved) {
                $alert->resolve($admin);
                $count++;
            }
        }

        return back()->with('success', "Resolved {$count} alerts.");
    }

    /**
     * Refresh alerts (regenerate)
     */
    public function refresh()
    {
        $result = $this->alertService->generateAllAlerts();
        $resolved = $this->alertService->autoResolveAlerts();

        $total = array_sum($result);

        return back()->with('success', "Generated {$total} new alerts. Auto-resolved {$resolved}.");
    }
}
