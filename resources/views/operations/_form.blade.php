@csrf

<div class="row g-3">
    <div class="col-md-4">
        <label for="symbol" class="form-label">Símbolo / contrato</label>
        <input type="text" name="symbol" id="symbol" class="form-control @error('symbol') is-invalid @enderror"
               value="{{ old('symbol', $operation?->symbol) }}" placeholder="BTC, SOL, ETH...">
        @error('symbol')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="direction" class="form-label">Dirección</label>
        <select name="direction" id="direction" class="form-select @error('direction') is-invalid @enderror">
            @foreach ($directions as $option)
                <option value="{{ $option->value }}" @selected(old('direction', $operation?->direction?->value ?? 'long') === $option->value)>
                    {{ $option->label() }}
                </option>
            @endforeach
        </select>
        @error('direction')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="quantity" class="form-label">Cantidad</label>
        <input type="number" step="0.00000001" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror"
               value="{{ old('quantity', $operation?->quantity) }}">
        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="entry_price" class="form-label">Precio de entrada</label>
        <input type="number" step="0.00000001" name="entry_price" id="entry_price" class="form-control @error('entry_price') is-invalid @enderror"
               value="{{ old('entry_price', $operation?->entry_price) }}">
        @error('entry_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="exit_price" class="form-label">Precio de salida <span class="text-muted">(vacío = abierta)</span></label>
        <input type="number" step="0.00000001" name="exit_price" id="exit_price" class="form-control @error('exit_price') is-invalid @enderror"
               value="{{ old('exit_price', $operation?->exit_price) }}">
        @error('exit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="fees" class="form-label">Comisiones</label>
        <input type="number" step="0.00000001" name="fees" id="fees" class="form-control @error('fees') is-invalid @enderror"
               value="{{ old('fees', $operation?->fees ?? 0) }}">
        @error('fees')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="opened_at" class="form-label">Fecha de apertura</label>
        <input type="date" name="opened_at" id="opened_at" class="form-control @error('opened_at') is-invalid @enderror"
               value="{{ old('opened_at', $operation?->opened_at?->format('Y-m-d')) }}">
        @error('opened_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="closed_at" class="form-label">Fecha de cierre</label>
        <input type="date" name="closed_at" id="closed_at" class="form-control @error('closed_at') is-invalid @enderror"
               value="{{ old('closed_at', $operation?->closed_at?->format('Y-m-d')) }}">
        @error('closed_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="market_session" class="form-label">Sesión de mercado</label>
        <select name="market_session" id="market_session" class="form-select @error('market_session') is-invalid @enderror">
            <option value="">Sin especificar</option>
            @foreach ($marketSessions as $option)
                <option value="{{ $option->value }}" @selected(old('market_session', $operation?->market_session?->value) === $option->value)>
                    {{ $option->label() }}
                </option>
            @endforeach
        </select>
        @error('market_session')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notas</label>
        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $operation?->notes) }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('operations.index') }}" class="btn btn-secondary">Cancelar</a>
</div>
