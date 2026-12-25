<?php

namespace App\Models;

use App\Enums\WorkOrderStatus;
use App\Exceptions\InvalidWorkOrderTransitionException;
use App\Observers\WorkOrderObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy([WorkOrderObserver::class])]
class WorkOrder extends Model
{
    protected $fillable = [
        'mechanic_id',
        'customer_name',
        'bike_model',
        'status',
        'priority',
    ];

    protected function casts(): array
    {
        return [
            'status' => WorkOrderStatus::class,
        ];
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(Mechanic::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(WorkOrderHistory::class);
    }

    /**
     * TODO: Enforce allowed state transitions, update status, and record WorkOrderHistory.
     */
    public function transitionTo(WorkOrderStatus|string $target, ?User $actor = null, ?string $note = null): self
    {
        throw new InvalidWorkOrderTransitionException('Not implemented');
    }
}
