<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Enums\Environment;

class SafeMigrateFresh extends Command
{
    private const ALLOWED_ENVIRONMENTS = [Environment::LOCAL->value, Environment::DEV->value];
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:safe-migrate-fresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run migrate:fresh only on non-production environments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if current environment is in the allowed list
        if (! in_array(app()->environment(), self::ALLOWED_ENVIRONMENTS, true)) {
            $this->error(
                'You may only run this command in the following environments: '
                    . implode(', ', self::ALLOWED_ENVIRONMENTS)
            );
            return 1;
        }

        $this->call('migrate:fresh', ['--seed' => true]);

        $this->info('Database migrated fresh and seeded.');
        return 0;
    }
}
