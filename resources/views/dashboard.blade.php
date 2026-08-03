@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 page-title-cinzel">Dashboard</h2>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">P&amp;L total</p>
                    <p class="fs-4 fw-semibold mb-0 {{ $metrics->totalPnl < 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($metrics->totalPnl, 2) }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Ganancia bruta</p>
                    <p class="fs-4 fw-semibold text-success mb-0">{{ number_format($metrics->grossWin, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Pérdida bruta</p>
                    <p class="fs-4 fw-semibold text-danger mb-0">{{ number_format($metrics->grossLoss, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Win rate</p>
                    <p class="fs-4 fw-semibold mb-0">{{ number_format($metrics->winRate, 1) }}%</p>
                    <p class="text-muted small mb-0">{{ $metrics->winningCount }}/{{ $metrics->totalClosed }} operaciones</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Ganancia promedio</p>
                    <p class="fs-4 fw-semibold text-success mb-0">{{ number_format($metrics->avgWin, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Pérdida promedio</p>
                    <p class="fs-4 fw-semibold text-danger mb-0">{{ number_format($metrics->avgLoss, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Profit factor</p>
                    <p class="fs-4 fw-semibold mb-0">
                        {{ is_infinite($metrics->profitFactor) ? '∞' : number_format($metrics->profitFactor, 2) }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Operaciones cerradas</p>
                    <p class="fs-4 fw-semibold mb-0">{{ $metrics->totalClosed }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            @if (empty($chartLabels))
                <p class="text-muted mb-0">Todavía no hay operaciones cerradas para graficar.</p>
            @else
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <h3 class="h6">P&amp;L por día</h3>
                        <canvas id="dailyPnlChart" height="220"></canvas>
                    </div>
                    <div class="col-md-6">
                        <h3 class="h6">Curva de equity</h3>
                        <canvas id="equityChart" height="220"></canvas>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('dashboard', $previousMonth) }}">&laquo; Anterior</a>
                <h3 class="h6 mb-0 text-capitalize">{{ $monthLabel }}</h3>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('dashboard', $nextMonth) }}">Siguiente &raquo;</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle mb-0">
                    <thead>
                        <tr class="text-uppercase small text-muted">
                            <th>Lun</th>
                            <th>Mar</th>
                            <th>Mié</th>
                            <th>Jue</th>
                            <th>Vie</th>
                            <th>Sáb</th>
                            <th>Dom</th>
                            <th>Semana</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($weeks as $week)
                            <tr>
                                @foreach ($week['days'] as $day)
                                    <td class="{{ ! $day['inMonth'] ? 'text-muted bg-light' : ($day['pnl'] === null || $day['pnl'] == 0 ? '' : ($day['pnl'] > 0 ? 'table-success' : 'table-danger')) }}">
                                        <div class="fw-semibold">{{ $day['date']->day }}</div>
                                        @if ($day['inMonth'] && $day['pnl'] !== null && $day['pnl'] != 0)
                                            <div class="small">{{ number_format($day['pnl'], 2) }}</div>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="fw-semibold {{ $week['total'] < 0 ? 'text-danger' : ($week['total'] > 0 ? 'text-success' : 'text-muted') }}">
                                    {{ number_format($week['total'], 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if (! empty($chartLabels))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const labels = @json($chartLabels);
            const dailyPnl = @json($chartDailyPnl);
            const equityCurve = @json($chartEquityCurve);

            new Chart(document.getElementById('dailyPnlChart'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'P&L por día',
                        data: dailyPnl,
                        backgroundColor: dailyPnl.map(v => v < 0 ? 'rgba(220,53,69,0.7)' : 'rgba(25,135,84,0.7)'),
                    }],
                },
                options: { responsive: true, plugins: { legend: { display: false } } },
            });

            new Chart(document.getElementById('equityChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Equity acumulada',
                        data: equityCurve,
                        borderColor: 'rgb(212,175,55)',
                        backgroundColor: 'rgba(212,175,55,0.15)',
                        fill: true,
                        tension: 0.2,
                    }],
                },
                options: { responsive: true, plugins: { legend: { display: false } } },
            });
        });
    </script>
@endif
@endsection
