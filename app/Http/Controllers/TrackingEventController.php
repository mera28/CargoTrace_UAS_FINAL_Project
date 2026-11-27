<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Services\TrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingEventController extends Controller
{
    public function __construct(protected TrackingService $trackingService)
    {
    }

    /**
     * Display a paginated listing of all global tracking events.
     */
    public function index(Request $request): View
    {
        $this->authorizeOperations();

        $query = TrackingEvent::with(['shipment.originLocation', 'shipment.destinationLocation', 'recorder']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereHas('shipment', function ($sq) use ($search) {
                    $sq->where('shipment_number', 'like', "%{$search}%");
                })
                ->orWhere('location_name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $trackingEvents = $query->latest('event_time')->latest('id')->paginate(15)->withQueryString();

        $validStatuses = config('cargotrace.valid_statuses', ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED']);

        return view('tracking_events.index', compact('trackingEvents', 'validStatuses'));
    }

    /**
     * Store a newly created tracking event for the shipment.
     */
    public function store(Request $request, Shipment $shipment): RedirectResponse
    {
        $this->authorizeOperations();

        $validated = $request->validate([
            'status' => ['required', 'string'],
            'location_name' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['required', 'string'],
            'event_time' => ['required', 'date'],
        ]);

        $this->trackingService->recordTrackingEvent($shipment, $validated, $request->user());

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Milestone '{$validated['status']}' at {$validated['location_name']} recorded successfully.");
    }

    /**
     * Authorize admin and operator roles.
     */
    protected function authorizeOperations(): void
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isOperator())) {
            abort(403, 'Unauthorized action: Only Administrators and Operators can manage operations.');
        }
    }
}
