<!-- AI Drawer Overlay -->
<div id="ai-overlay" class="fixed inset-0 z-40 hidden bg-black/10 backdrop-blur-[1px]"></div>

<!-- AI Drawer -->
<div id="ai-drawer" data-conversation-id="{{ $conversationId }}"
    class="fixed bottom-24 right-4 z-50 flex h-[600px] max-h-[calc(100vh-140px)] w-[min(calc(100vw-2rem),400px)] translate-x-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest shadow-2xl transition-transform duration-300 sm:right-8">

    <!-- Header -->
    <div class="flex items-start justify-between gap-4 border-b border-outline-variant bg-surface-container-low px-5 py-4">
        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">auto_awesome</span>
                <h2 class="text-lg font-semibold text-on-surface">AI Assistant</h2>
            </div>

            <p class="mt-1 text-sm text-on-surface-variant">
                Ask me anything.
            </p>
        </div>

        <button id="close-ai" class="app-icon-button shrink-0" aria-label="Close AI assistant" type="button">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <!-- Messages -->
    <div id="chat-messages" class="custom-scrollbar flex-1 space-y-6 overflow-y-auto bg-surface px-5 py-6">
        @if ($conversation->isEmpty())
            <div id="chat-empty" class="flex h-full items-center justify-center">
                <div class="max-w-xs text-center">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary-fixed text-primary">
                        <span class="material-symbols-outlined text-3xl">auto_awesome</span>
                    </div>

                    <h3 class="text-lg font-semibold text-on-surface">
                        AI Assistant
                    </h3>

                    <p class="mt-2 text-sm text-on-surface-variant">
                        Ask a question to get started.
                    </p>
                </div>
            </div>
        @else
            @foreach ($conversation as $message)
                {{-- $message->role is cast to the MessageRole enum on the model,
                     so compare against the enum case rather than a raw string. --}}
                @if ($message->role === \Laravel\Ai\Messages\MessageRole::User)
                    <div class="flex justify-end">
                        <div class="max-w-[90%] rounded-xl rounded-tr-sm bg-primary px-4 py-3 text-on-primary shadow-sm">
                            <div class="prose prose-invert prose-sm max-w-none">
                                {!! Str::markdown($message->content) !!}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex">
                        <div class="ai-assistant-bubble max-w-[90%] rounded-xl rounded-tl-sm px-4 py-3 shadow-sm">
                            <div class="prose prose-sm max-w-none ai-assistant-copy">
                                {{-- `structured` (cast to boolean) tells us whether `content`
                                     is a JSON-encoded payload from a HasStructuredOutput
                                     agent, or plain markdown text. See MessageService. --}}
                                @if ($message->structured)
                                    @php
                                        $post = json_decode($message->content, true);
                                    @endphp

                                    {!! Str::markdown('# ' . ($post['title'] ?? '') . "\n\n" . ($post['content'] ?? '')) !!}
                                @else
                                    {!! Str::markdown($message->content) !!}
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>

    <!-- Typing -->
    <div id="typing" class="hidden bg-surface px-5 pb-3">
        <div class="inline-flex items-center gap-2 rounded-full bg-surface-container px-4 py-2 text-sm text-on-surface-variant">
            <span class="h-2 w-2 animate-bounce rounded-full bg-primary"></span>
            <span class="h-2 w-2 animate-bounce rounded-full bg-primary [animation-delay:.2s]"></span>
            <span class="h-2 w-2 animate-bounce rounded-full bg-primary [animation-delay:.4s]"></span>
        </div>
    </div>

    <!-- Footer -->
    <div class="border-t border-outline-variant bg-surface-container-lowest p-4">
        <div class="flex items-end gap-3 rounded-xl border border-outline-variant bg-surface p-2 focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10">
            <textarea id="chat-input" rows="2" placeholder="Ask AI..."
                class="max-h-40 flex-1 resize-none border-0 bg-transparent p-2 text-sm text-on-surface outline-none placeholder:text-outline focus:ring-0"></textarea>

            <button id="send-message"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary text-on-primary transition hover:bg-primary-container"
                aria-label="Send message" type="button">
                <span class="material-symbols-outlined">arrow_forward</span>
            </button>
        </div>
    </div>
</div>

<button id="open-ai"
    class="group fixed bottom-8 right-8 z-30 flex items-center gap-3 rounded-full bg-primary px-5 py-4 text-on-primary shadow-xl transition-all duration-300 hover:-translate-y-0.5 hover:bg-primary-container"
    type="button">
    <span class="material-symbols-outlined">auto_awesome</span>
    <span class="max-w-0 overflow-hidden whitespace-nowrap text-sm font-medium transition-all duration-300 group-hover:max-w-xs">
        AI Assistant
    </span>
</button>
