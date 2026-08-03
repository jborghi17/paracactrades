@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0 page-title-cinzel">Operaciones</h2>
        <a href="{{ route('operations.create') }}" class="btn btn-primary">Nueva operación</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('operations.index') }}" class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label for="symbol" class="form-label">Símbolo</label>
                    <input type="text" name="symbol" id="symbol" class="form-control" value="{{ $filters['symbol'] ?? '' }}">
                </div>

                <div class="col-md-2">
                    <label for="direction" class="form-label">Dirección</label>
                    <select name="direction" id="direction" class="form-select">
                        <option value="">Todas</option>
                        @foreach ($directions as $option)
                            <option value="{{ $option->value }}" @selected(($filters['direction'] ?? '') === $option->value)>
                                {{ $option->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="status" class="form-label">Estado</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Todas</option>
                        <option value="open" @selected(($filters['status'] ?? '') === 'open')>Abiertas</option>
                        <option value="closed" @selected(($filters['status'] ?? '') === 'closed')>Cerradas</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="from" class="form-label">Desde</label>
                    <input type="date" name="from" id="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
                </div>

                <div class="col-md-2">
                    <label for="to" class="form-label">Hasta</label>
                    <input type="date" name="to" id="to" class="form-control" value="{{ $filters['to'] ?? '' }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-secondary w-100">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Símbolo</th>
                        <th>Dirección</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Cantidad</th>
                        <th>Comisiones</th>
                        <th>P&amp;L neto</th>
                        <th>Apertura</th>
                        <th>Cierre</th>
                        <th>Sesión</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($operations as $operation)
                        <tr>
                            <td class="fw-semibold">{{ $operation->symbol }}</td>
                            <td>{{ $operation->direction->label() }}</td>
                            <td>{{ number_format((float) $operation->entry_price, 2) }}</td>
                            <td>{{ $operation->exit_price !== null ? number_format((float) $operation->exit_price, 2) : '—' }}</td>
                            <td>{{ rtrim(rtrim((string) $operation->quantity, '0'), '.') }}</td>
                            <td>{{ number_format((float) $operation->fees, 2) }}</td>
                            <td class="fw-semibold {{ $operation->isClosed() && $operation->net_pnl < 0 ? 'text-danger' : ($operation->isClosed() ? 'text-success' : 'text-muted') }}">
                                {{ $operation->isClosed() ? number_format($operation->net_pnl, 2) : 'Abierta' }}
                            </td>
                            <td class="text-muted">{{ $operation->opened_at->format('d/m/Y') }}</td>
                            <td class="text-muted">{{ $operation->closed_at?->format('d/m/Y') ?? '—' }}</td>
                            <td class="text-muted">{{ $operation->market_session?->label() ?? '—' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('operations.edit', $operation) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="POST" action="{{ route('operations.destroy', $operation) }}" class="d-inline" onsubmit="return confirm('¿Borrar esta operación?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">No hay operaciones cargadas todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $operations->links() }}
        </div>
    </div>
</div>
@endsection
