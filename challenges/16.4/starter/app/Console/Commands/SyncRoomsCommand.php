<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SyncRoomsCommand extends Command
{
    protected $signature = 'channel:sync-rooms {--max-pages=}';

    protected $description = 'Sync rooms from the channel manager cursor API with checkpoint resume';

    public const EXIT_PARTIAL = 2;

    public function handle(): int
    {
        // TODO: Implement cursor-based room import with checkpointing.
        $this->error('Not implemented');

        return self::FAILURE;
    }
}
