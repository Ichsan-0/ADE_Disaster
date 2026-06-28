<?php

namespace App\Http\Controllers;

use App\Models\FactEvent;
use App\Models\RefDisaster;
use App\Models\RefLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── KPI Summary Cards ─────────────────────────────────────────────
        $totalEvents       = FactEvent::count();
        $totalDeaths       = FactEvent::sum('total_deaths');
        $totalAffected     = FactEvent::sum('total_affected');
        $totalDamageUsd    = FactEvent::sum('total_damage_usd');
        $totalCountries    = RefLocation::count();
        $totalDisasterTypes = RefDisaster::distinct('disaster_type')->count('disaster_type');

        // ── Events per Year (line chart) ──────────────────────────────────
        $eventsByYear = FactEvent::select('start_year', DB::raw('COUNT(*) as total_events'),
                DB::raw('SUM(total_deaths) as deaths'),
                DB::raw('SUM(total_affected) as affected'))
            ->whereNotNull('start_year')
            ->groupBy('start_year')
            ->orderBy('start_year')
            ->get();

        // ── Events by Disaster Group (donut chart) ────────────────────────
        $disasterGroups = FactEvent::join('ref_disaster', 'fact_event.disaster_subtype', '=', 'ref_disaster.disaster_subtype')
            ->select('ref_disaster.disaster_group', DB::raw('COUNT(*) as total'))
            ->groupBy('ref_disaster.disaster_group')
            ->orderByDesc('total')
            ->get();

        // ── Events by Disaster Type (bar chart) ───────────────────────────
        $disasterTypes = FactEvent::join('ref_disaster', 'fact_event.disaster_subtype', '=', 'ref_disaster.disaster_subtype')
            ->select('ref_disaster.disaster_type', DB::raw('COUNT(*) as total'),
                DB::raw('SUM(fact_event.total_deaths) as deaths'))
            ->groupBy('ref_disaster.disaster_type')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // ── Top 10 Countries by Event Count ───────────────────────────────
        $topCountries = FactEvent::join('ref_location', 'fact_event.iso', '=', 'ref_location.iso')
            ->select('ref_location.country', 'ref_location.region',
                DB::raw('COUNT(*) as total_events'),
                DB::raw('SUM(fact_event.total_deaths) as deaths'),
                DB::raw('SUM(fact_event.total_affected) as affected'))
            ->groupBy('ref_location.country', 'ref_location.region')
            ->orderByDesc('total_events')
            ->limit(10)
            ->get();

        // ── Events by Region (horizontal bar chart) ───────────────────────
        $regionStats = FactEvent::join('ref_location', 'fact_event.iso', '=', 'ref_location.iso')
            ->select('ref_location.region',
                DB::raw('COUNT(*) as total_events'),
                DB::raw('SUM(fact_event.total_deaths) as deaths'),
                DB::raw('SUM(fact_event.total_affected) as affected'),
                DB::raw('SUM(fact_event.total_damage_usd) as damage'))
            ->groupBy('ref_location.region')
            ->orderByDesc('total_events')
            ->get();

        // ── Deadliest Events ──────────────────────────────────────────────
        $deadliestEvents = FactEvent::join('ref_location', 'fact_event.iso', '=', 'ref_location.iso')
            ->join('ref_disaster', 'fact_event.disaster_subtype', '=', 'ref_disaster.disaster_subtype')
            ->select('fact_event.dis_no', 'fact_event.start_year',
                'fact_event.total_deaths', 'fact_event.total_affected',
                'fact_event.total_damage_usd', 'ref_location.country',
                'ref_disaster.disaster_type', 'fact_event.disaster_subtype')
            ->whereNotNull('fact_event.total_deaths')
            ->orderByDesc('fact_event.total_deaths')
            ->limit(10)
            ->get();

        // ── Decade trends ─────────────────────────────────────────────────
        $decadeTrends = FactEvent::select(
                DB::raw('FLOOR(start_year/10)*10 AS decade'),
                DB::raw('COUNT(*) as total_events'),
                DB::raw('SUM(total_deaths) as deaths'),
                DB::raw('SUM(total_affected) as affected')
            )
            ->whereNotNull('start_year')
            ->groupBy('decade')
            ->orderBy('decade')
            ->get();

        return view('dashboard', compact(
            'totalEvents', 'totalDeaths', 'totalAffected', 'totalDamageUsd',
            'totalCountries', 'totalDisasterTypes',
            'eventsByYear', 'disasterGroups', 'disasterTypes',
            'topCountries', 'regionStats', 'deadliestEvents', 'decadeTrends'
        ));
    }

    public function events(Request $request)
    {
        $query = FactEvent::with(['location', 'disaster'])
            ->select('fact_event.*',
                'ref_location.country', 'ref_location.region',
                'ref_disaster.disaster_type', 'ref_disaster.disaster_group')
            ->leftJoin('ref_location', 'fact_event.iso', '=', 'ref_location.iso')
            ->leftJoin('ref_disaster', 'fact_event.disaster_subtype', '=', 'ref_disaster.disaster_subtype');

        // Filters
        if ($request->year) {
            $query->where('fact_event.start_year', $request->year);
        }
        if ($request->region) {
            $query->where('ref_location.region', $request->region);
        }
        if ($request->disaster_type) {
            $query->where('ref_disaster.disaster_type', $request->disaster_type);
        }
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('ref_location.country', 'like', "%{$request->search}%")
                  ->orWhere('ref_disaster.disaster_type', 'like', "%{$request->search}%")
                  ->orWhere('fact_event.dis_no', 'like', "%{$request->search}%");
            });
        }

        $events = $query->orderByDesc('fact_event.start_year')->paginate(20)->withQueryString();

        $years = FactEvent::select('start_year')->distinct()->orderByDesc('start_year')->pluck('start_year');
        $regions = RefLocation::select('region')->distinct()->whereNotNull('region')->pluck('region');
        $disasterTypes = RefDisaster::select('disaster_type')->distinct()->whereNotNull('disaster_type')->pluck('disaster_type');

        return view('events', compact('events', 'years', 'regions', 'disasterTypes'));
    }
}
