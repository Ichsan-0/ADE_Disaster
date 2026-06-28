@extends('layouts.app')

@section('title', 'Event Data — DisasterIQ')
@section('page-title', 'Event Data')
@section('page-subtitle', 'Browse & filter all disaster records · fact_event')

@section('content')

{{-- ── Filter Bar ────────────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('events') }}" class="animate-up">
    <div class="filter-row">
        <input type="text" name="search" class="filter-input" placeholder="🔍 Search country, type, ID..."
               value="{{ request('search') }}" style="min-width:220px;">

        <select name="year" class="filter-select">
            <option value="">All Years</option>
            @foreach($years as $y)
                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>

        <select name="region" class="filter-select">
            <option value="">All Regions</option>
            @foreach($regions as $r)
                <option value="{{ $r }}" {{ request('region') == $r ? 'selected' : '' }}>{{ $r }}</option>
            @endforeach
        </select>

        <select name="disaster_type" class="filter-select">
            <option value="">All Disaster Types</option>
            @foreach($disasterTypes as $dt)
                <option value="{{ $dt }}" {{ request('disaster_type') == $dt ? 'selected' : '' }}>{{ $dt }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-filter">Apply Filters</button>
        <a href="{{ route('events') }}" class="btn-filter" style="background:#1a2236;border:1px solid var(--border);text-decoration:none;display:inline-flex;align-items:center;">Reset</a>
    </div>
</form>

{{-- ── Stats Strip ──────────────────────────────────────────────────── --}}
<div style="display:flex;gap:16px;margin-bottom:20px;flex-wrap:wrap;" class="animate-up delay-1">
    <div style="padding:10px 20px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-sm);font-size:13px;">
        <span style="color:var(--text-muted);">Showing </span>
        <strong class="mono" style="color:var(--accent-blue);">{{ number_format($events->total()) }}</strong>
        <span style="color:var(--text-muted);"> records</span>
    </div>
    @if(request()->hasAny(['search', 'year', 'region', 'disaster_type']))
    <div style="padding:10px 20px;background:rgba(251,113,133,.08);border:1px solid rgba(251,113,133,.2);border-radius:var(--radius-sm);font-size:13px;color:var(--accent-rose);">
        🔽 Filtered results
    </div>
    @endif
</div>

{{-- ── Data Table ───────────────────────────────────────────────────── --}}
<div class="card animate-up delay-2" style="overflow-x:auto;">
    <table class="data-table" style="min-width:900px;">
        <thead>
            <tr>
                <th>Dis. No</th>
                <th>Country</th>
                <th>Region</th>
                <th>Disaster Type</th>
                <th>Subtype</th>
                <th style="text-align:center;">Year</th>
                <th style="text-align:right;">Deaths</th>
                <th style="text-align:right;">Affected</th>
                <th style="text-align:right;">Damage (USD)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $e)
            <tr>
                <td>
                    <code style="font-size:11px;background:rgba(79,142,247,.08);padding:2px 6px;border-radius:4px;color:var(--accent-blue);">
                        {{ $e->dis_no }}
                    </code>
                </td>
                <td style="font-weight:600;color:var(--text-primary);">{{ $e->country ?? '—' }}</td>
                <td>
                    @if($e->region)
                    <span class="tag tag-region" style="font-size:10px;">{{ $e->region }}</span>
                    @else —
                    @endif
                </td>
                <td>
                    @if($e->disaster_type)
                    <span class="tag tag-natural" style="font-size:10px;">{{ $e->disaster_type }}</span>
                    @else —
                    @endif
                </td>
                <td style="font-size:12px;color:var(--text-muted);">{{ $e->disaster_subtype ?? '—' }}</td>
                <td class="mono" style="text-align:center;font-weight:700;color:var(--text-secondary);">
                    {{ $e->start_year ?? '—' }}
                </td>
                <td class="mono" style="text-align:right;color:{{ $e->total_deaths ? 'var(--accent-rose)' : 'var(--text-muted)' }};">
                    {{ $e->total_deaths ? number_format($e->total_deaths) : '—' }}
                </td>
                <td class="mono" style="text-align:right;color:{{ $e->total_affected ? 'var(--accent-amber)' : 'var(--text-muted)' }};">
                    {{ $e->total_affected ? number_format($e->total_affected) : '—' }}
                </td>
                <td class="mono" style="text-align:right;color:{{ $e->total_damage_usd ? 'var(--accent-green)' : 'var(--text-muted)' }};">
                    {{ $e->total_damage_usd ? '$' . number_format($e->total_damage_usd, 0) : '—' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center;padding:48px;color:var(--text-muted);">
                    No records found for the selected filters.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="pagination-wrap">
        {{ $events->links() }}
    </div>
</div>

@endsection
