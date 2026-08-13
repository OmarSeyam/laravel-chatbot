<?php

namespace Chatbot;

use Chatbot\Console\Commands\InstallCommand;
use Illuminate\Support\ServiceProvider;

class ChatbotServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/agents.php', 'agents');

        // Bound as a string so nothing tries to autoload the interface/class
        // before `php artisan chatbot:install` has copied them into the
        // application's app/Ai directory.
        $this->app->bind(
            'App\\Ai\\Contracts\\LLMClient',
            'App\\Ai\\Clients\\LaravelAIClient',
        );
    }

    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/agents.php' => config_path('agents.php'),
        ], 'chatbot-config');

        // These migrations ALTER the agent_conversations / agent_conversation_messages
        // tables that laravel/ai's own migrations create — they don't create
        // tables themselves, so laravel/ai's migrations must run first.
        // Published (not auto-loaded) so the file actually lands in your
        // database/migrations directory, where you can read or edit it.
        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'chatbot-migrations');

        $this->commands([
            InstallCommand::class,
        ]);
    }
}
