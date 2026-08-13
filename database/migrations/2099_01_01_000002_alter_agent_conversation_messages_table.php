<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Same idea as the agent_conversations migration alongside this one:
 * laravel/ai already creates `agent_conversation_messages`. This migration
 * only adds (or, for columns that already exist, changes to the shape this
 * package expects) the extra columns AgentConversationMessage needs —
 * agent, user_id, structured, and the metadata columns.
 *
 * Published (not auto-loaded) by `php artisan chatbot:install` — make sure
 * laravel/ai's own migration has already been published and run first.
 *
 * Note on `agent`: it's added as NOT NULL with no default, matching how
 * MessageService always supplies a value when creating a message. If this
 * runs against a table that already has rows, adding a non-nullable column
 * without a default will fail on some database engines — add ->nullable()
 * or ->default('') here if that applies to you.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_conversation_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('agent_conversation_messages', 'agent')) {
                $table->string('agent');
            }

            if (! Schema::hasColumn('agent_conversation_messages', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            } else {
                $table->foreignId('user_id')->nullable()->change()->constrained()->nullOnDelete();
            }

            // Marks whether `content` holds a JSON-encoded structured
            // payload (true) or plain text (false) — see the note on
            // AgentConversationMessage::$casts.
            if (! Schema::hasColumn('agent_conversation_messages', 'structured')) {
                $table->boolean('structured')->default(false);
            }

            if (! Schema::hasColumn('agent_conversation_messages', 'attachments')) {
                $table->json('attachments')->nullable();
            } else {
                $table->json('attachments')->nullable()->change();
            }

            if (! Schema::hasColumn('agent_conversation_messages', 'tool_calls')) {
                $table->json('tool_calls')->nullable();
            } else {
                $table->json('tool_calls')->nullable()->change();
            }

            if (! Schema::hasColumn('agent_conversation_messages', 'tool_results')) {
                $table->json('tool_results')->nullable();
            } else {
                $table->json('tool_results')->nullable()->change();
            }

            if (! Schema::hasColumn('agent_conversation_messages', 'usage')) {
                $table->json('usage')->nullable();
            } else {
                $table->json('usage')->nullable()->change();
            }

            if (! Schema::hasColumn('agent_conversation_messages', 'meta')) {
                $table->json('meta')->nullable();
            } else {
                $table->json('meta')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('agent_conversation_messages', function (Blueprint $table) {
            foreach (['meta', 'usage', 'tool_results', 'tool_calls', 'attachments', 'structured'] as $column) {
                if (Schema::hasColumn('agent_conversation_messages', $column)) {
                    $table->dropColumn($column);
                }
            }

            if (Schema::hasColumn('agent_conversation_messages', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            if (Schema::hasColumn('agent_conversation_messages', 'agent')) {
                $table->dropColumn('agent');
            }
        });
    }
};
