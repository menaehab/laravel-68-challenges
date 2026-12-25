<?php

namespace App\Enums;

enum WorkOrderStatus: string
{
    case Received = 'received';
    case Diagnosed = 'diagnosed';
    case InRepair = 'in_repair';
    case Ready = 'ready';
    case PickedUp = 'picked_up';
    case Cancelled = 'cancelled';

    public function isOpen(): bool
    {
        return in_array($this, [
            self::Received,
            self::Diagnosed,
            self::InRepair,
            self::Ready,
        ], true);
    }
}
