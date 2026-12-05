<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShiftController extends Controller
{
    /**
     * Display a listing of all shifts with filters.
     */
    public function index(Request $request)
    {
        $this->authorizeAction('view-shifts', 'view-bills', 'admin|management|front_desk');
        $query = Shift::with(['user.department', 'payments'])->latest('opened_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('opened_at', $request->date);
        }

        $shifts = $query->paginate(15)->withQueryString();
        $activeShift = auth()->user()->activeShift();

        return view('shifts.index', compact('shifts', 'activeShift'));
    }

    /**
     * Show form to open a new shift.
     */
    public function create()
    {
        $this->authorizeAction('manage-shifts', 'view-bills', 'admin|management|front_desk');
        $activeShift = auth()->user()->activeShift();
        if ($activeShift) {
            return redirect()->route('shifts.current')->with('info', 'You already have an active shift in progress.');
        }

        // Get the latest closed shift's handover notes for context
        $lastShift = Shift::where('status', 'closed')->latest('closed_at')->first();

        return view('shifts.create', compact('lastShift'));
    }

    /**
     * Open a new shift for the current user.
     */
    public function store(Request $request)
    {
        $this->authorizeAction('manage-shifts', 'view-bills', 'admin|management|front_desk');
        $request->validate([
            'shift_name' => 'required|string|max:100',
            'opening_float' => 'required|numeric|min:0',
        ]);

        $activeShift = auth()->user()->activeShift();
        if ($activeShift) {
            return redirect()->route('shifts.current')->with('error', 'You already have an active shift open.');
        }

        $shift = Shift::create([
            'user_id' => auth()->id(),
            'shift_name' => $request->shift_name,
            'opened_at' => now(),
            'opening_float' => $request->opening_float,
            'status' => 'open',
        ]);

        return redirect()->route('shifts.current')->with('success', "Shift '{$shift->shift_name}' started successfully with float GH₵" . number_format($shift->opening_float, 2));
    }

    /**
     * Display the current user's active shift dashboard.
     */
    public function current()
    {
        $this->authorizeAction('manage-shifts', 'view-bills', 'admin|management|front_desk');
        $shift = auth()->user()->activeShift();
        if (!$shift) {
            return redirect()->route('shifts.create')->with('info', 'You do not have an active shift. Please open a shift to begin cashiering.');
        }

        $shift->load(['payments.bill.customer', 'payments.bill.booking.room']);
        $breakdown = $shift->payment_breakdown;
        $expectedCash = $shift->calculateExpectedCash();

        // Recent handover notes from other staff
        $previousHandover = Shift::where('status', 'closed')
            ->where('id', '!=', $shift->id)
            ->latest('closed_at')
            ->first();

        return view('shifts.current', compact('shift', 'breakdown', 'expectedCash', 'previousHandover'));
    }

    /**
     * Close the specified shift with blind drop cash reconciliation and handover notes.
     */
    public function close(Request $request, Shift $shift)
    {
        $this->authorizeAction('manage-shifts', 'view-bills', 'admin|management|front_desk');
        if ($shift->status !== 'open') {
            return back()->with('error', 'This shift is already closed.');
        }

        // Only owner or admin can close
        if ($shift->user_id !== auth()->id() && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('management')) {
            abort(403, 'Unauthorized to close this shift.');
        }

        $request->validate([
            'actual_cash' => 'required|numeric|min:0',
            'handover_notes' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($request, $shift) {
            $expectedCash = $shift->calculateExpectedCash();
            $actualCash = (float) $request->actual_cash;
            $difference = $actualCash - $expectedCash;

            $shift->update([
                'closed_at' => now(),
                'expected_cash' => $expectedCash,
                'actual_cash' => $actualCash,
                'cash_difference' => $difference,
                'handover_notes' => $request->handover_notes,
                'status' => 'closed',
            ]);
        });

        return redirect()->route('shifts.show', $shift)->with('success', 'Shift closed and reconciled successfully.');
    }

    /**
     * Show a detailed shift report / Z-Report.
     */
    public function show(Shift $shift)
    {
        $this->authorizeAction('view-shifts', 'view-bills', 'admin|management|front_desk');
        $shift->load(['user.department', 'payments.bill.customer', 'payments.bill.booking.room']);
        $breakdown = $shift->payment_breakdown;

        return view('shifts.show', compact('shift', 'breakdown'));
    }

    /**
     * Render a standalone, print-optimised shift record page.
     * Accessible by the shift owner, admin, or management roles.
     */
    public function print(Shift $shift)
    {
        $this->authorizeAction('view-shifts', 'view-bills', 'admin|management|front_desk');
        // Authorise: only owner, admin, or management may print
        if (
            $shift->user_id !== auth()->id()
            && !auth()->user()->hasRole('admin')
            && !auth()->user()->hasRole('management')
        ) {
            abort(403, 'Unauthorized to print this shift record.');
        }

        $shift->load(['user.department', 'payments.bill.customer', 'payments.bill.booking.room']);
        $breakdown = $shift->payment_breakdown;

        return view('shifts.print', compact('shift', 'breakdown'));
    }
}
