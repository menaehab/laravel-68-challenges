<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExportDownloadsCommand extends Command
{
    protected $signature = 'export:downloads {path} {--checkpoint=} {--chunk=100}';

    protected $description = 'Export podcast downloads to CSV with primary-key chunking and resume';

    public function handle(): int
    {
        // TODO: Implement resumable primary-key chunked CSV export of downloads.
        $this->error('Not implemented');

        return self::FAILURE;
    }
}
