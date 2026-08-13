const dom = {
    get drawer() { return document.getElementById('ai-drawer'); },
    get overlay() { return document.getElementById('ai-overlay'); },
    get openButton() { return document.getElementById('open-ai'); },
    get closeButton() { return document.getElementById('close-ai'); },
    get messages() { return document.getElementById('chat-messages'); },
    get input() { return document.getElementById('chat-input'); },
    get sendButton() { return document.getElementById('send-message'); },
    get typing() { return document.getElementById('typing'); },
    get empty() { return document.getElementById('chat-empty'); },
    get conversationId() { return this.drawer?.dataset.conversationId ?? null; },
    get conversationField() { return document.getElementById('conversation-id'); },

    // Example of how to access your form fields if they exist in your HTML
    get title() { return document.getElementById('post-title'); },
    get content() { return document.getElementById('post-content') || document.getElementById('mytextarea'); },

};

export default dom;