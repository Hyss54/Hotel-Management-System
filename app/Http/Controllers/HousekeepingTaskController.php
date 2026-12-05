<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\User;
use App\Models\HousekeepingTask;
use App\Models\InventoryTransaction;
use App\Models\LaundryItem;
use App\Services\HousekeepingLinenSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class HousekeepingTaskController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('view-housekeeping-tasks');
        HousekeepingLinenSetup::ensureReady();

        $query = HousekeepingTask::with(['room', 'assignee', 'creator'])->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->room_id) {
            $query->where('room_id', $request->room_id);
        }

        $tasks = $query->paginate(20)->withQueryString();
        $rooms = Room::orderBy('room_number')->get();
        $laundryItems = LaundryItem::where('is_active', true)->orderBy('name')->get();

        $hasRoomColumn = HousekeepingLinenSetup::hasColumn('room_id');
        $hasIssueDateColumn = HousekeepingLinenSetup::hasColumn('issue_date');

        $txnRelations = $hasRoomColumn ? ['item', 'creator', 'room'] : ['item', 'creator'];

        $pendingRequests = InventoryTransaction::with($txnRelations)
            ->latest()
            ->take(25)
            ->get();

        $pendingRestocks = InventoryTransaction::with(['item', 'creator'])
            ->where('transaction_type', 'restock')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $todayIssuedQuery = InventoryTransaction::with($txnRelations)
            ->where('transaction_type', 'daily_issue');

        if ($hasIssueDateColumn) {
            $todayIssuedQuery->where(function ($q) {
                $q->whereDate('issue_date', today())
                  ->orWhere(function ($q2) {
                      $q2->whereNull('issue_date')->whereDate('created_at', today());
                  });
            });
        } else {
            $todayIssuedQuery->whereDate('created_at', today());
        }

        $todayIssuedTransactions = $todayIssuedQuery->latest()->get();

        $linenSummary = [
            'available' => (int) $laundryItems->sum('stock_quantity'),
            'in_use' => (int) $laundryItems->sum('in_housekeeping_quantity'),
            'dirty' => (int) $laundryItems->sum('dirty_quantity'),
            'total' => (int) $laundryItems->sum(fn ($item) => $item->total_stock),
            'picked_today' => (int) $todayIssuedTransactions->sum('quantity'),
        ];

        return view('housekeeping.index', compact(
            'tasks',
            'rooms',
            'laundryItems',
            'pendingRequests',
            'pendingRestocks',
            'todayIssuedTransactions',
            'linenSummary'
        ));
    }

    public function create()
    {
        Gate::authorize('manage-housekeeping-tasks');
        $rooms = Room::where('is_active', true)->get();
        $staff = User::whereHas('department', function ($q) {
            $q->where('name', 'Housekeeping');
        })->get();

        // If no housekeeping staff, just get all users for now to avoid blocking
        if ($staff->isEmpty()) {
            $staff = User::all();
        }

        return view('housekeeping.create', compact('rooms', 'staff'));
    }

    public function store(Request $request)
    {
        Gate::authorize('manage-housekeeping-tasks');
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'task_type' => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $data['created_by'] = auth()->id();
        $data['status'] = 'pending';

        HousekeepingTask::create($data);

        return redirect()->route('housekeeping.index')->with('success', 'Housekeeping task scheduled.');
    }

    public function edit(HousekeepingTask $housekeeping)
    {
        $this->authorizeAction('edit-housekeeping-tasks', 'manage-housekeeping-tasks');
        $rooms = Room::where('is_active', true)->get();
        $staff = User::all(); // Simplified for now

        return view('housekeeping.edit', compact('housekeeping', 'rooms', 'staff'));
    }

    public function update(Request $request, HousekeepingTask $housekeeping)
    {
        $this->authorizeAction('edit-housekeeping-tasks', 'manage-housekeeping-tasks');
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'task_type' => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:pending,in_progress,completed',
            'notes' => 'nullable|string',
        ]);

        $housekeeping->update($data);

        // Sync room status
        if ($housekeeping->status == 'in_progress') {
            $housekeeping->room->update(['status' => 'cleaning']);
        } elseif ($housekeeping->status == 'completed') {
            $housekeeping->room->update(['status' => 'available']);
        }

        return redirect()->route('housekeeping.index')->with('success', 'Housekeeping task updated.');
    }

    public function destroy(HousekeepingTask $housekeeping)
    {
        $this->authorizeAction('delete-housekeeping-tasks', 'manage-housekeeping-tasks');
        $housekeeping->delete();
        return redirect()->route('housekeeping.index')->with('success', 'Housekeeping task deleted.');
    }

    public function updateStatus(Request $request, HousekeepingTask $housekeeping)
    {
        Gate::authorize('update-housekeeping-status');
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $housekeeping->update(['status' => $request->status]);

        // Sync room status
        if ($request->status == 'in_progress') {
            $housekeeping->room->update(['status' => 'cleaning']);
        } elseif ($request->status == 'completed') {
            $housekeeping->room->update(['status' => 'available']);
        }

        return back()->with('success', 'Task status updated.');
    }
}
