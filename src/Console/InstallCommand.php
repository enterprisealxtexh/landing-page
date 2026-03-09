<?php

namespace Alxtexh\LandingKit\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    protected $signature   = 'landing-kit:install {--views : Also publish views for full customisation}';
    protected $description = 'Install the Landing Kit package (publishes config and optional views)';

    public function handle(): void
    {
        $this->info('Installing Landing Kit...');

        // Publish config
        $this->callSilently('vendor:publish', [
            '--tag'   => 'landing-kit-config',
            '--force' => false,
        ]);
        $this->line('  <fg=green>✔</> Config published → <fg=cyan>config/landing-kit.php</>');

        // Optionally publish views
        if ($this->option('views')) {
            $this->callSilently('vendor:publish', [
                '--tag'   => 'landing-kit-views',
                '--force' => false,
            ]);
            $this->line('  <fg=green>✔</> Views published → <fg=cyan>resources/views/vendor/landing-kit/</>');
        }

        $this->newLine();
        $this->line('  <options=bold>Next steps:</>');
        $this->line('  1. Edit <fg=cyan>config/landing-kit.php</> to set your brand, colors, and contact info.');
        $this->line('  2. Copy your logo to <fg=cyan>public/logo/logo.png</> (or update <fg=cyan>logo_path</> in config).');
        $this->line('  3. Run <fg=cyan>npm run build</> to compile Tailwind styles.');
        $this->line('  4. Set <fg=cyan>register_routes => false</> if you want to define <fg=cyan>GET /</> yourself.');
        $this->newLine();
        $this->info('Landing Kit installed successfully! 🚀');
    }
}
