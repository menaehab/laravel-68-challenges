<?php

namespace App\Console\Commands;

use App\Services\BillingGateway;
use Illuminate\Console\Command;

class RenewSubscriptionsCommand extends Command
{
    protected $signature = 'renew:subscriptions {--dry-run} {--chunk=50}';

    protected $description = 'Renew due active subscriptions safely with locking, chunking, and dry-run support';

    public const EXIT_LOCKED = 2;

    public function __construct(
        private readonly BillingGateway $gateway,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        // TODO: Acquire Cache::lock('renew:subscriptions'), process due subscriptions in chunks,
        // support --dry-run, isolate per-record failures, and return appropriate exit codes.
        $this->error('Not implemented');

        return self::FAILURE;
    }
}
