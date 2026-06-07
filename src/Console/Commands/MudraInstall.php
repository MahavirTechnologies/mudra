<?php

namespace Mahavirtech\Mudra\Console\Commands;

use Illuminate\Console\Command;
use Mahavirtech\Mudra\Database\Seeders\MudraDatabaseSeeder;

class MudraInstall extends Command
{
    protected $signature = 'mudra:install
                            {--seed : Run the Mudra seeders after migration}
                            {--force : Force re-publish config even if it already exists}';

    protected $description = 'Install the Mudra school fees collection package';

    public function handle(): int
    {
        $this->info('Installing Mudra...');

        // Publish config
        $this->call('vendor:publish', [
            '--tag' => 'mudra-config',
            '--force' => $this->option('force'),
        ]);

        // Run migrations
        $this->info('Running migrations...');
        $this->call('migrate');

        // Optionally seed
        if ($this->option('seed')) {
            $this->info('Running Mudra seeders...');
            $this->call('db:seed', ['--class' => MudraDatabaseSeeder::class]);
        }

        $this->newLine();
        $this->info('✓ Mudra installed successfully.');
        $this->newLine();
        $this->line('Next steps:');
        $this->line('  1. Register the plugin in your Filament panel provider:');
        $this->line('     ->plugin(\Mahavirtech\Mudra\MudraPlugin::make())');
        $this->line('  2. Run `php artisan storage:link` if not already done.');
        $this->line('  3. Visit /admin to get started.');

        return self::SUCCESS;
    }
}
