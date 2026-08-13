<?php

namespace Chatbot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    protected $signature = 'chatbot:install {--force : Overwrite any files that already exist}';

    protected $description = 'Publish the chatbot config, migrations, and app/Ai, app/Models, and UI source files into this application';

    public function handle(): int
    {
        $publishParams = ['--tag' => 'chatbot-config'];
        $migrateParams = ['--tag' => 'chatbot-migrations'];

        if ($this->option('force')) {
            $publishParams['--force'] = true;
            $migrateParams['--force'] = true;
        }

        $this->call('vendor:publish', $publishParams);
        $this->call('vendor:publish', $migrateParams);

        $force = (bool) $this->option('force');

        $this->copyStubs(__DIR__.'/../../../stubs/app', app_path(), 'app', $force);
        $this->copyStubs(__DIR__.'/../../../stubs/resources', resource_path(), 'resources', $force);

        $this->components->info('Chatbot files published.');

        $this->components->warn('A few more things before it works:');
        $this->line('  1. Make sure laravel/ai is installed: composer require laravel/ai');
        $this->line('  2. Publish and run laravel/ai\'s OWN migrations first — they create the agent_conversations');
        $this->line('     and agent_conversation_messages tables the migration just published above builds on:');
        $this->line('       php artisan vendor:publish --provider="Laravel\\Ai\\AiServiceProvider"');
        $this->line('       php artisan migrate');
        $this->line('     (If you already ran php artisan migrate before laravel/ai\'s tables existed, this');
        $this->line('     package\'s migration is safe to run again — every column it adds is guarded.)');
        $this->line('  3. Add at least one agent alias to config/agents.php.');
        $this->line('  4. app/Models/AgentConversation.php ships with an example post() relation to a Post model.');
        $this->line('     Replace it with a relation to whichever model(s) in your app should be linked back to a');
        $this->line('     conversation — add a conversation_id foreign key to that model\'s table and reference it there.');
        $this->line('  5. Schedule pruning, e.g. in routes/console.php: Schedule::command(\'model:prune\')->daily();');
        $this->line('  6. Wire up the UI — see the README\'s "UI" section for the csrf meta tag, the fetch URL in');
        $this->line('     resources/js/ai/api.js, the app.js import, and the CSS/npm packages the chat widget needs.');

        return self::SUCCESS;
    }

    private function copyStubs(string $from, string $to, string $label, bool $force): void
    {
        foreach (File::allFiles($from) as $file) {
            $relative = $file->getRelativePathname();
            $destination = $to.DIRECTORY_SEPARATOR.$relative;

            if (File::exists($destination) && ! $force) {
                $this->components->warn("Skipped (already exists): {$label}/{$relative}");

                continue;
            }

            File::ensureDirectoryExists(dirname($destination));
            File::copy($file->getPathname(), $destination);
            $this->components->task("{$label}/{$relative}");
        }
    }
}
