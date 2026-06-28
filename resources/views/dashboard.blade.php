@extends('layouts.app')

@section('title', 'Dashboard — DisasterIQ')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Global Disaster Intelligence · ujian_ade_disaster')

@section('content')
{{-- ══ KPI CARDS ════════════════════════════════════════════════════════════ --}}
<div class="kpi-grid">
    <div class="kpi-card animate-up" style="--kpi-color:#4f8ef7;--kpi-bg:rgba(79,142,247,.12);">
        <div class="kpi-icon">⚡</div>
        <div class="kpi-value mono">{{ number_format($totalEvents) }}</div>
        <div class="kpi-label">Total Disaster Events</div>
        <div class="kpi-sub">All recorded events globally</div>
    </div>
    <div class="kpi-card animate-up delay-1" style="--kpi-color:#fb7185;--kpi-bg:rgba(251,113,133,.12);">
        <div class="kpi-icon">💀</div>
        <div class="kpi-value mono">{{ number_format($totalDeaths) }}</div>
        <div class="kpi-label">Total Deaths</div>
        <div class="kpi-sub">Across all recorded events</div>
    </div>
    <div class="kpi-card animate-up delay-2" style="--kpi-color:#fbbf24;--kpi-bg:rgba(251,191,36,.12);">
        <div class="kpi-icon">🏥</div>
        <div class="kpi-value mono">{{ number_format($totalAffected / 1000000, 1) }}M</div>
        <div class="kpi-label">People Affected</div>
        <div class="kpi-sub">{{ number_format($totalAffected) }} individuals</div>
    </div>
    <div class="kpi-card animate-up delay-3" style="--kpi-color:#a78bfa;--kpi-bg:rgba(167,139,250,.12);">
        <div class="kpi-icon">💵</div>
        <div class="kpi-value mono">${{ number_format($totalDamageUsd / 1000000000, 1) }}B</div>
        <div class="kpi-label">Total Damage (USD)</div>
        <div class="kpi-sub">Economic losses recorded</div>
    </div>
    <div class="kpi-card animate-up delay-4" style="--kpi-color:#34d399;--kpi-bg:rgba(52,211,153,.12);">
        <div class="kpi-icon">🌐</div>
        <div class="kpi-value mono">{{ number_format($totalCountries) }}</div>
        <div class="kpi-label">Countries Covered</div>
        <div class="kpi-sub">{{ $regionStats->count() }} global regions</div>
    </div>
    <div class="kpi-card animate-up delay-4" style="--kpi-color:#22d3ee;--kpi-bg:rgba(34,211,238,.12);">
        <div class="kpi-icon">🏷️</div>
        <div class="kpi-value mono">{{ number_format($totalDisasterTypes) }}</div>
        <div class="kpi-label">Disaster Types</div>
        <div class="kpi-sub">Unique classifications</div>
    </div>
</div>

{{-- ══ ROW 1: Timeline + Donut ════════════════════════════════════════════ --}}
<div class="charts-row charts-row-3 animate-up delay-1">
    <div class="card chart-wrap">
        <div class="card-title">
            <span class="dot" style="background:#4f8ef7"></span>
            Disaster Events Over Time
        </div>
        <canvas id="yearChart" height="90"></canvas>
    </div>
    <div class="card chart-wrap">
        <div class="card-title">
            <span class="dot" style="background:#a78bfa"></span>
            By Disaster Group
        </div>
        <canvas id="donutChart" height="160"></canvas>
        <div id="donutLegend" style="margin-top:16px;"></div>
    </div>
</div>

{{-- ══ ROW 2: Disaster Types Bar + Region Bars ════════════════════════════ --}}
<div class="charts-row charts-row-2 animate-up delay-2">
    <div class="card chart-wrap">
        <div class="card-title">
            <span class="dot" style="background:#34d399"></span>
            Top 10 Disaster Types (Events vs Deaths)
        </div>
        <canvas id="typeChart" height="120"></canvas>
    </div>
    <div class="card chart-wrap">
        <div class="card-title">
            <span class="dot" style="background:#fbbf24"></span>
            Events by Region
        </div>
        <canvas id="regionChart" height="120"></canvas>
    </div>
</div>

{{-- ══ ROW 3: Decade Trend + Top Countries ═══════════════════════════════ --}}
<div class="charts-row charts-row-2 animate-up delay-3">
    <div class="card chart-wrap">
        <div class="card-title">
            <span class="dot" style="background:#22d3ee"></span>
            Decade Trend — Events & Deaths
        </div>
        <canvas id="decadeChart" height="120"></canvas>
    </div>
    <div class="card">
        <div class="card-title">
            <span class="dot" style="background:#fb7185"></span>
            Top 5 Regions — Affected Population
        </div>
        @php $maxAffected = $regionStats->max('affected'); @endphp
        @foreach($regionStats->sortByDesc('affected')->take(5) as $region)
        <div style="margin-bottom:16px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                <span style="font-size:13px;font-weight:600;color:var(--text-primary);">{{ $region->region }}</span>
                <span class="mono" style="font-size:12px;color:var(--text-muted);">{{ number_format($region->affected / 1000000, 1) }}M</span>
            </div>
            <div class="progress-bar-wrap">
                <div class="progress-bar">
                    <div class="progress-bar-fill" style="width:{{ $maxAffected > 0 ? round($region->affected / $maxAffected * 100) : 0 }}%;background:linear-gradient(90deg,#4f8ef7,#a78bfa);"></div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- ══ TABLES ROW ════════════════════════════════════════════════════════ --}}
<div class="charts-row charts-row-2 animate-up delay-4">
    {{-- Top Countries Table --}}
    <div class="card">
        <div class="card-title">
            <span class="dot" style="background:#4f8ef7"></span>
            Top 10 Countries by Event Count
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Country</th>
                        <th>Region</th>
                        <th style="text-align:right">Events</th>
                        <th style="text-align:right">Deaths</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topCountries as $i => $c)
                    <tr>
                        <td>
                            <span class="rank-badge {{ $i === 0 ? 'gold' : ($i === 1 ? 'silver' : ($i === 2 ? 'bronze' : '')) }}">
                                {{ $i + 1 }}
                            </span>
                        </td>
                        <td style="font-weight:600;color:var(--text-primary);">{{ $c->country }}</td>
                        <td><span class="tag tag-region">{{ $c->region }}</span></td>
                        <td class="mono" style="text-align:right;">{{ number_format($c->total_events) }}</td>
                        <td class="mono" style="text-align:right;color:var(--accent-rose);">{{ number_format($c->deaths) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Deadliest Events Table --}}
    <div class="card">
        <div class="card-title">
            <span class="dot" style="background:#fb7185"></span>
            10 Deadliest Events on Record
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Country</th>
                        <th>Type</th>
                        <th>Year</th>
                        <th style="text-align:right">Deaths</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($deadliestEvents as $i => $e)
                    <tr>
                        <td>
                            <span class="rank-badge {{ $i === 0 ? 'gold' : ($i === 1 ? 'silver' : ($i === 2 ? 'bronze' : '')) }}">
                                {{ $i + 1 }}
                            </span>
                        </td>
                        <td style="font-weight:600;color:var(--text-primary);">{{ $e->country ?? 'Unknown' }}</td>
                        <td>
                            <span class="tag {{ str_contains(strtolower($e->disaster_type ?? ''), 'natural') ? 'tag-natural' : 'tag-tech' }}"
                                  style="font-size:10px;">
                                {{ $e->disaster_type ?? $e->disaster_subtype }}
                            </span>
                        </td>
                        <td class="mono" style="color:var(--text-muted);">{{ $e->start_year }}</td>
                        <td class="mono" style="text-align:right;color:var(--accent-rose);font-weight:700;">
                            {{ number_format($e->total_deaths) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const ACCENT_BLUE   = '#4f8ef7';
const ACCENT_CYAN   = '#22d3ee';
const ACCENT_PURPLE = '#a78bfa';
const ACCENT_ROSE   = '#fb7185';
const ACCENT_AMBER  = '#fbbf24';
const ACCENT_GREEN  = '#34d399';

Chart.defaults.color = '#94a3b8';
Chart.defaults.borderColor = 'rgba(99,130,219,.15)';
Chart.defaults.font.family = "'Inter', sans-serif";

// ── Data from PHP ──────────────────────────────────────────────────────
const yearLabels  = {!! $eventsByYear->pluck('start_year') !!};
const yearEvents  = {!! $eventsByYear->pluck('total_events') !!};
const yearDeaths  = {!! $eventsByYear->pluck('deaths') !!};

const groupLabels = {!! $disasterGroups->pluck('disaster_group') !!};
const groupData   = {!! $disasterGroups->pluck('total') !!};

const typeLabels  = {!! $disasterTypes->pluck('disaster_type') !!};
const typeEvents  = {!! $disasterTypes->pluck('total') !!};
const typeDeaths  = {!! $disasterTypes->pluck('deaths') !!};

const regionLabels  = {!! $regionStats->pluck('region') !!};
const regionEvents  = {!! $regionStats->pluck('total_events') !!};
const regionDeaths  = {!! $regionStats->pluck('deaths') !!};

const decadeLabels = {!! $decadeTrends->pluck('decade') !!};
const decadeEvents = {!! $decadeTrends->pluck('total_events') !!};
const decadeDeaths = {!! $decadeTrends->pluck('deaths') !!};

// ── Helper ──────────────────────────────────────────────────────────────
function makeGradient(ctx, colors) {
    const g = ctx.createLinearGradient(0, 0, 0, ctx.canvas.height);
    g.addColorStop(0, colors[0]);
    g.addColorStop(1, colors[1]);
    return g;
}

// ══ CHART 1: Year Timeline (line) ══════════════════════════════════════
const yearCtx = document.getElementById('yearChart').getContext('2d');
const yearGrad = yearCtx.createLinearGradient(0, 0, 0, 260);
yearGrad.addColorStop(0, 'rgba(79,142,247,.35)');
yearGrad.addColorStop(1, 'rgba(79,142,247,0)');

new Chart(yearCtx, {
    type: 'line',
    data: {
        labels: yearLabels,
        datasets: [{
            label: 'Events',
            data: yearEvents,
            borderColor: ACCENT_BLUE,
            backgroundColor: yearGrad,
            fill: true,
            tension: 0.4,
            pointRadius: 2,
            pointHoverRadius: 5,
            borderWidth: 2,
        }, {
            label: 'Deaths',
            data: yearDeaths,
            borderColor: ACCENT_ROSE,
            backgroundColor: 'transparent',
            fill: false,
            tension: 0.4,
            pointRadius: 2,
            pointHoverRadius: 5,
            borderWidth: 2,
            borderDash: [5, 3],
            yAxisID: 'y2',
        }]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'top', labels: { boxWidth: 12, padding: 16 } } },
        scales: {
            x: { grid: { color: 'rgba(99,130,219,.1)' }, ticks: { maxTicksLimit: 12 } },
            y: { grid: { color: 'rgba(99,130,219,.1)' }, title: { display: true, text: 'Events' } },
            y2: { position: 'right', grid: { display: false }, title: { display: true, text: 'Deaths' } },
        }
    }
});

// ══ CHART 2: Donut — Disaster Group ════════════════════════════════════
const donutColors = [ACCENT_BLUE, ACCENT_ROSE, ACCENT_CYAN, ACCENT_AMBER, ACCENT_PURPLE, ACCENT_GREEN];
const donutCtx = document.getElementById('donutChart').getContext('2d');
new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: groupLabels,
        datasets: [{ data: groupData, backgroundColor: donutColors, borderWidth: 3, borderColor: '#1a2236', hoverOffset: 8 }]
    },
    options: {
        cutout: '68%',
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (c) => ` ${c.label}: ${c.raw.toLocaleString()} events` } }
        }
    }
});
// Custom legend
const donutLegend = document.getElementById('donutLegend');
groupLabels.forEach((l, i) => {
    const total = groupData.reduce((a, b) => a + b, 0);
    const pct = ((groupData[i] / total) * 100).toFixed(1);
    donutLegend.innerHTML += `
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
            <span style="width:10px;height:10px;border-radius:50%;background:${donutColors[i]};flex-shrink:0;"></span>
            <span style="font-size:13px;flex:1;color:var(--text-secondary);">${l}</span>
            <span style="font-size:12px;font-weight:700;color:var(--text-primary);font-family:'JetBrains Mono',monospace;">${pct}%</span>
        </div>`;
});

// ══ CHART 3: Disaster Types Bar ═════════════════════════════════════════
const typeCtx = document.getElementById('typeChart').getContext('2d');
new Chart(typeCtx, {
    type: 'bar',
    data: {
        labels: typeLabels,
        datasets: [{
            label: 'Events',
            data: typeEvents,
            backgroundColor: ACCENT_BLUE + 'cc',
            borderRadius: 4,
            yAxisID: 'y',
        }, {
            label: 'Deaths',
            data: typeDeaths,
            backgroundColor: ACCENT_ROSE + 'cc',
            borderRadius: 4,
            yAxisID: 'y2',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top', labels: { boxWidth: 12 } } },
        scales: {
            x: { grid: { display: false }, ticks: { maxRotation: 30, font: { size: 11 } } },
            y: { grid: { color: 'rgba(99,130,219,.1)' }, title: { display: true, text: 'Events' } },
            y2: { position: 'right', grid: { display: false }, title: { display: true, text: 'Deaths' } },
        }
    }
});

// ══ CHART 4: Region Bar ═════════════════════════════════════════════════
const regionCtx = document.getElementById('regionChart').getContext('2d');
new Chart(regionCtx, {
    type: 'bar',
    data: {
        labels: regionLabels,
        datasets: [{
            label: 'Events',
            data: regionEvents,
            backgroundColor: [ACCENT_PURPLE, ACCENT_CYAN, ACCENT_AMBER, ACCENT_GREEN, ACCENT_ROSE].map(c => c + 'cc'),
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: 'rgba(99,130,219,.1)' } },
            y: { grid: { display: false } },
        }
    }
});

// ══ CHART 5: Decade Trend (bar + line) ══════════════════════════════════
const decadeCtx = document.getElementById('decadeChart').getContext('2d');
new Chart(decadeCtx, {
    type: 'bar',
    data: {
        labels: decadeLabels.map(d => d + 's'),
        datasets: [{
            label: 'Events',
            data: decadeEvents,
            backgroundColor: ACCENT_CYAN + '99',
            borderRadius: 5,
            yAxisID: 'y',
        }, {
            type: 'line',
            label: 'Deaths',
            data: decadeDeaths,
            borderColor: ACCENT_AMBER,
            backgroundColor: 'transparent',
            tension: 0.4,
            pointRadius: 4,
            borderWidth: 2,
            yAxisID: 'y2',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top', labels: { boxWidth: 12 } } },
        scales: {
            x: { grid: { display: false } },
            y: { grid: { color: 'rgba(99,130,219,.1)' }, title: { display: true, text: 'Events' } },
            y2: { position: 'right', grid: { display: false }, title: { display: true, text: 'Deaths' } },
        }
    }
});
</script>
@endpush
