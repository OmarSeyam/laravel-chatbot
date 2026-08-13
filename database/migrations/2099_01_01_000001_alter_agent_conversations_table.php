<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * laravel/ai already creates the `agent_conversations` table (via its own
 * migration, published from Laravel\Ai\AiServiceProvider) once you publish
 * and run it. This migration does not create that table — it only adjusts
 * the `user_id` column this package's AgentConversation model needs on top
 * of it: adding it if it's missing, or changing it to the shape this
 * package expects (nullable, foreign key with a null-on-delete) if a
 * column by that name already exists.
 *
 * This migration is published (not auto-loaded) by `php artisan
 * chatbot:install`, so it needs to run after laravel/ai's own migration —
 * make sure that one has already been published and run first.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_conversations', function (Blueprint $table) {
            if (! Schema::hasColumn('agent_conversations', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            } else {
                $table->foreignId('user_id')->nullable()->change()->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('agent_conversations', function (Blueprint $table) {
            if (Schema::hasColumn('agent_conversations', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
