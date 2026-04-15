<?php

namespace Tudorcrisan1231\FilamentForge\Commands;

use Illuminate\Console\Command;

class FilamentForgeCommand extends Command
{
    public $signature = 'filament-forge';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
