<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Helpers\CacheHelper;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use App\Helpers\DBHelper;

class HolidayController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Holiday::class, 'holiday');
    }

    /**
     * Display the Calendar View.
     */
    public function index(Request $request)
    {
        $includePast = $request->boolean('past', false);

        // One query to rule them all (per state)
        $holidays = Holiday::query()
            ->when(!$includePast, function ($query) {
                // Default view: Everything from today onwards
                return $query->where('holiday_date', '>=', now()->startOfDay());
            })
            ->when($includePast, function ($query) {
                // History view: Everything before today
                return $query->where('holiday_date', '<', now()->startOfDay());
            })
            ->orderBy('holiday_date', 'asc')
            ->get();

        return Inertia::render('Holiday/Index', [
            'holidays' => $holidays->toArray(),
            'past' => $includePast,
        ]);
    }

    /**
     * Show the form for creating a new holiday.
     * Triggered by the dynamic CreateButton.
     */
    public function create(Request $request)
    {
        return back()->with('modal', [
        'component' => 'Holiday/Create',
        'props' => [
            'form_input_groups' => Holiday::formInputGroups(),
            'submit_route' => route('holiday.store'),
            'initial_date' => $request->query('date', Carbon::today()->format('YYYY-MM-DD')),
        ]]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'details' => 'required|array|min:1',
            'deatils.*.name' => 'required|string|max:255',
            'deatils.*.holiday_date' => 'required|date|unique:holidays,holiday_date',
            'deatils.*.is_non_working' => 'boolean',
            'deatils.*.is_working' => 'boolean',
            'deatils.*.is_recurring' => 'boolean'
        ]);

        $holidays = [];

        //Set pending_budget for Each Account Update
        foreach($request->details as $holiday)
        {
            array_push($holidays, 
            [
                'name' => $holiday['name'],
                'holiday_date' => $holiday['holiday_date'],
                'is_non_working' => $holiday['is_non_working'],
                'is_working' => $holiday['is_working'],
                'is_recurring' => $holiday['is_recurring'],
            ]);
        }
        
        $ret = DBHelper::BulkUpdateTable('holidays', array_values($holidays), ['name', 'holiday_date', 'is_non_working', 'is_working', 'is_recurring'], 'holiday_date');

        if($ret['updated'] > 0)
        {                
            CacheHelper::Cache('holidays', true);
        }

        return back()->with('success', $ret['updated'] . ' Holidays created successfully.');
    }

    /**
     * Triggered dynamically when clicking an existing holiday on the calendar.
     */
    public function edit(Holiday $holiday)
    {
        return back()->with('modal', [
        'component' => 'Holiday/Edit',
        'props' => [
            'holiday' => $holiday, // Renamed from 'item' to be specific
            'form_input_groups' => Holiday::formInputGroups(),
            'submit_route' => route('holiday.update', $holiday->id),
        ]]);
    }

    public function update(Request $request, Holiday $holiday)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'holiday_date' => 'required|date|unique:holidays,holiday_date,' . $holiday->id,
            'is_non_working' => 'boolean',
            'is_working' => 'boolean',
            'is_recurring' => 'boolean'
        ]);

        $holiday->update($request->only(['name', 'holiday_date', 'is_non_working', 'is_working', 'is_recurring']));

        // Only update cache if the holiday is in the future
        if ($holiday->holiday_date->isFuture()) {
            CacheHelper::Cache('holidays', false, $holiday);
        }

        return back()->with('success', $holiday->name . ' updated successfully.');
    }

    public function destroy(Holiday $holiday)
    {
        $isFuture = $holiday->holiday_date->isFuture();
        
        $holiday->delete();

        // Only refresh the cache if we just removed a future holiday
        if ($isFuture) {
            CacheHelper::Cache('holidays', true);
        }

        return back()->with('success', 'Holiday removed.');
    }
}