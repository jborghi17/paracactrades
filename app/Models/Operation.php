<?php

namespace App\Models;

use App\Enums\MarketSession;
use App\Enums\OperationDirection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Operation extends Model
{
    /** @use HasFactory<\Database\Factories\OperationFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'symbol',
        'direction',
        'entry_price',
        'exit_price',
        'quantity',
        'fees',
        'opened_at',
        'closed_at',
        'market_session',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'direction' => OperationDirection::class,
            'market_session' => MarketSession::class,
            'entry_price' => 'decimal:8',
            'exit_price' => 'decimal:8',
            'quantity' => 'decimal:8',
            'fees' => 'decimal:8',
            'opened_at' => 'date',
            'closed_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeClosed(Builder $query): void
    {
        $query->whereNotNull('exit_price');
    }

    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('exit_price');
    }

    public function isClosed(): bool
    {
        return $this->exit_price !== null;
    }

    protected function grossPnl(): Attribute
    {
        return Attribute::get(function (): ?float {
            if ($this->exit_price === null) {
                return null;
            }

            $entry = (float) $this->entry_price;
            $exit = (float) $this->exit_price;
            $qty = (float) $this->quantity;

            return $this->direction === OperationDirection::Short
                ? ($entry - $exit) * $qty
                : ($exit - $entry) * $qty;
        });
    }

    protected function netPnl(): Attribute
    {
        return Attribute::get(function (): ?float {
            if ($this->gross_pnl === null) {
                return null;
            }

            return $this->gross_pnl - (float) $this->fees;
        });
    }
}
