<?php

namespace Paparee\BalePraban\Commands;

use Illuminate\Console\Command;

class BalePrabanCommand extends Command
{
    public $signature = 'bale-praban';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
