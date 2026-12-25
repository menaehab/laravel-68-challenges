<?php

namespace App\Console\Commands;

use App\Services\MealBillingGateway;
use Illuminate\Console\Command;

class RenewMealKitsCommand extends Command
{
    protected $signature = 'mealkit:renew {--dry-run} {--chunk=50}';

    protected $description = 'Renew due meal kit subscriptions safely with locking, chunking, and reporting';

    public const EXIT_LOCKED = 2;

    public function __construct(
        private readonly MealBillingGateway $gateway,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        // TODO: Acquire Cache::lock('mealkit:renew'), chunk due active subscriptions,
        // prevent duplicate renewals, output JSON summary report, and return 0/1/2.
        $this->error('Not implemented');

        return self::FAILURE;
    }
}
