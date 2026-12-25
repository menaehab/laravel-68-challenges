<?php

namespace App\Models;

use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['type', 'status', 'result', 'error'])]
class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;
}
