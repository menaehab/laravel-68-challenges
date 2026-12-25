<?php

namespace App\Models;

use Database\Factories\PrintOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['album_name', 'copies', 'customer_email', 'status', 'status_history', 'printed_at', 'error'])]
class PrintOrder extends Model
{
    /** @use HasFactory<PrintOrderFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status_history' => 'array',
            'printed_at' => 'datetime',
        ];
    }

    public function transitionTo(string $status): void
    {
        $history = $this->status_history ?? [];
        $history[] = $status;

        $this->status = $status;
        $this->status_history = $history;
        $this->save();
    }
}
