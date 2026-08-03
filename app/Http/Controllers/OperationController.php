<?php

namespace App\Http\Controllers;

use App\Enums\MarketSession;
use App\Enums\OperationDirection;
use App\Models\Operation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class OperationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $operations = Operation::query()
            ->where('user_id', $request->user()->id)
            ->when($request->filled('symbol'), fn ($q) => $q->where('symbol', 'like', '%'.$request->input('symbol').'%'))
            ->when($request->filled('direction'), fn ($q) => $q->where('direction', $request->input('direction')))
            ->when($request->input('status') === 'open', fn ($q) => $q->open())
            ->when($request->input('status') === 'closed', fn ($q) => $q->closed())
            ->when($request->filled('from'), fn ($q) => $q->whereDate('opened_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('opened_at', '<=', $request->input('to')))
            ->orderByDesc('opened_at')
            ->paginate(15)
            ->withQueryString();

        return view('operations.index', [
            'operations' => $operations,
            'directions' => OperationDirection::cases(),
            'filters' => $request->only(['symbol', 'direction', 'status', 'from', 'to']),
        ]);
    }

    public function create()
    {
        return view('operations.create', [
            'directions' => OperationDirection::cases(),
            'marketSessions' => MarketSession::cases(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateOperation($request);

        $request->user()->operations()->create($data);

        return redirect()->route('operations.index')->with('status', 'Operación cargada correctamente.');
    }

    public function edit(Operation $operation)
    {
        $this->authorizeOwner($operation);

        return view('operations.edit', [
            'operation' => $operation,
            'directions' => OperationDirection::cases(),
            'marketSessions' => MarketSession::cases(),
        ]);
    }

    public function update(Request $request, Operation $operation)
    {
        $this->authorizeOwner($operation);

        $data = $this->validateOperation($request);

        $operation->update($data);

        return redirect()->route('operations.index')->with('status', 'Operación actualizada correctamente.');
    }

    public function destroy(Operation $operation)
    {
        $this->authorizeOwner($operation);

        $operation->delete();

        return redirect()->route('operations.index')->with('status', 'Operación borrada.');
    }

    private function authorizeOwner(Operation $operation): void
    {
        abort_if($operation->user_id !== auth()->id(), 404);
    }

    private function validateOperation(Request $request): array
    {
        $validator = ValidatorFacade::make($request->all(), [
            'symbol' => ['required', 'string', 'max:20'],
            'direction' => ['required', Rule::enum(OperationDirection::class)],
            'entry_price' => ['required', 'numeric', 'min:0'],
            'exit_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['required', 'numeric', 'min:0.00000001'],
            'fees' => ['required', 'numeric', 'min:0'],
            'opened_at' => ['required', 'date'],
            'closed_at' => ['nullable', 'date', 'after_or_equal:opened_at'],
            'market_session' => ['nullable', Rule::enum(MarketSession::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $validator->after(function (Validator $validator) use ($request) {
            $hasExitPrice = $request->filled('exit_price');
            $hasClosedAt = $request->filled('closed_at');

            if ($hasExitPrice !== $hasClosedAt) {
                $validator->errors()->add(
                    'exit_price',
                    'Cargá precio de salida y fecha de cierre juntos, o dejá ambos vacíos para una operación abierta.'
                );
            }
        });

        return $validator->validate();
    }
}
