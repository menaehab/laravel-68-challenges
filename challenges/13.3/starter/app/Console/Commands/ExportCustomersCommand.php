<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExportCustomersCommand extends Command
{
    protected $signature = 'export:customers {path} {--checkpoint=} {--chunk=100}';

    protected $description = 'Export customers to CSV in resumable primary-key chunks';

    public function handle(): int
    {
        // TODO: Implement primary-key chunked CSV export with checkpointing and resume support.
        $this->error('Not implemented');

        return self::FAILURE;
    }
}
