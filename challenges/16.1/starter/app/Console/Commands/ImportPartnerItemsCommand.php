<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportPartnerItemsCommand extends Command
{
    protected $signature = 'import:partner-items {--max-pages=}';

    protected $description = 'Import items from the cursor-paginated partner API with checkpointing';

    public const EXIT_PARTIAL = 2;

    public function handle(): int
    {
        // TODO: Walk cursor API, upsert by partner_id, persist checkpoint, and handle --max-pages.
        $this->error('Not implemented');

        return self::FAILURE;
    }
}
