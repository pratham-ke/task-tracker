<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HolidayController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of holidays.
     */
    public function index(Request $request)
    {
        $year = $request->get('year', now()->year);
        
        $holidays = Holiday::where('year', $year)
            ->with('creator')
            ->orderBy('date')
            ->get();

        $years = Holiday::selectRaw('DISTINCT year')
            ->orderBy('year', 'desc')
            ->pluck('year');

        if ($years->isEmpty()) {
            $years = collect([now()->year]);
        }

        return view('holidays.index', compact('holidays', 'years', 'year'));
    }

    /**
     * Show a single holiday (for AJAX).
     */
    public function show(Holiday $holiday)
    {
        return response()->json($holiday);
    }

    /**
     * Store a newly created holiday.
     */
    public function store(Request $request)
    {
        // Check permission
        if (!Auth::user()->can('manage holidays')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have permission to manage holidays.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $validated['year'] = date('Y', strtotime($validated['date']));
        $validated['created_by'] = Auth::id();

        $holiday = Holiday::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Holiday added successfully',
            'holiday' => $holiday->load('creator'),
        ]);
    }

    /**
     * Update the specified holiday.
     */
    public function update(Request $request, Holiday $holiday)
    {
        // Check permission
        if (!Auth::user()->can('manage holidays')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have permission to manage holidays.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $validated['year'] = date('Y', strtotime($validated['date']));

        $holiday->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Holiday updated successfully',
            'holiday' => $holiday->load('creator'),
        ]);
    }

    /**
     * Remove the specified holiday.
     */
    public function destroy(Holiday $holiday)
    {
        // Check permission
        if (!Auth::user()->can('manage holidays')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have permission to manage holidays.',
            ], 403);
        }

        $holiday->delete();

        return response()->json([
            'success' => true,
            'message' => 'Holiday deleted successfully',
        ]);
    }
}
