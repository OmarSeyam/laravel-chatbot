import { registerEvents } from './chat';
import state from './state';

function init() {
    registerEvents();

    if (state.conversationId) {
        console.log('Conversation:', state.conversationId);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}