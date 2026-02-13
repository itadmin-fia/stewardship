<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Helpers\CacheHelper;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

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
            'holidays' => $holidays,
            'past' => $includePast,
        ]);
    }

    /**
     * Triggered dynamically when clicking an empty date on the calendar.
     */
    public function create(Request $request)
    {
        $selectedDate = $request->input('date'); 

        return Inertia::render('Holiday/Create', [
            'form_input_groups' => Holiday::formInputGroups(),
            'record_type' => 'Holiday',
            'submit_route' => route('holiday.store'),
            'cancel_route' => route('holiday.index'),
            'form_data' => [
                'initial_date' => $selectedDate
            ],
            'breadcrumbs' => [
                ['label' => 'Leave Management', 'href' => ''],
                ['label' => 'Holidays', 'href' => route('holiday.index')]
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'holiday_date' => 'required|date|unique:holidays,holiday_date',
            'is_recurring' => 'boolean'
        ]);

        $holiday = Holiday::create($request->only(['name', 'holiday_date', 'is_recurring']));

        // Only cache if the holiday is in the future
        if ($holiday->holiday_date->isFuture()) {
            CacheHelper::Cache('holidays', false, $holiday);
        }

        return to_route('holiday.index')->with('success', 'Holiday added successfully.');
    }

    /**
     * Triggered dynamically when clicking an existing holiday on the calendar.
     */
    public function edit(Holiday $holiday)
    {
        return Inertia::render('Holiday/Edit', [
            'item' => $holiday,
            'form_input_groups' => Holiday::formInputGroups(),
            'record_type' => 'Holiday',
            'submit_route' => route('holiday.update', $holiday->id),
            'cancel_route' => route('holiday.index'),
            'breadcrumbs' => [
                ['label' => 'Leave Management', 'href' => ''],
                ['label' => 'Holidays', 'href' => route('holiday.index')],
                ['label' => $holiday->name, 'href' => '']
            ]
        ]);
    }

    public function update(Request $request, Holiday $holiday)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'holiday_date' => 'required|date|unique:holidays,holiday_date,' . $holiday->id,
            'is_recurring' => 'boolean'
        ]);

        $holiday->update($request->only(['name', 'holiday_date', 'is_recurring']));

        // Only update cache if the holiday is in the future
        if ($holiday->holiday_date->isFuture()) {
            CacheHelper::Cache('holidays', false, $holiday);
        }

        return to_route('holiday.index')->with('success', 'Holiday updated.');
    }

    public function destroy(Holiday $holiday)
    {
        $isFuture = $holiday->holiday_date->isFuture();
        
        $holiday->delete();

        // Only refresh the cache if we just removed a future holiday
        if ($isFuture) {
            CacheHelper::Cache('holidays', true);
        }

        return to_route('holiday.index')->with('success', 'Holiday removed.');
    }
}