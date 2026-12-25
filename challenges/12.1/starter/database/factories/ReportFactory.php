<?php

namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => 'sales',
            'status' => 'queued',
            'result' => null,
            'error' => null,
        ];
    }
}
