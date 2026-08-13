import dom from './dom';
import state from './state';

import * as api from './api';
import * as ui from './ui';

async function send() {

    const message = dom.input.value.trim();

    if (!message || state.loading) {
        return;
    }

    state.loading = true;

    ui.setLoading(true);

    ui.appendUserMessage(message);

    dom.input.value = '';
    dom.input.style.height = 'auto';

    ui.showTyping();

    try {

        const response = await api.sendMessage({

            prompt: message,

            conversation_id: state.conversationId,
        });

        state.conversationId = response.conversation_id;

        if (dom.conversationField) {
            dom.conversationField.value = response.conversation_id;
        }

        ui.hideTyping();

        // ui.fillForm(response.content); // Uncomment this line if you want to fill a form with the response content 
        //  (You can customize this based on your form structure)

        // ui.appendStructuredMessage(response.content); // Uncomment this line if you want to append a structured message with the response content 
        //  (You can customize this based on your structured message format)

        ui.appendAssistantMessage(response.content);


    } catch (error) {

        ui.hideTyping();

        console.error(error);

    } finally {

        state.loading = false;

        ui.setLoading(false);

    }
}

export function registerEvents() {

    state.conversationId = dom.conversationId;

    dom.openButton?.addEventListener('click', ui.openDrawer);

    dom.closeButton?.addEventListener('click', ui.closeDrawer);

    dom.overlay?.addEventListener('click', ui.closeDrawer);

    document.addEventListener('keydown', event => {

        if (event.key === 'Escape') {

            ui.closeDrawer();

        }

    });

    dom.sendButton?.addEventListener('click', send);

    dom.input?.addEventListener('keydown', event => {

        if (event.key === 'Enter' && !event.shiftKey) {

            event.preventDefault();

            send();

        }

    });

    dom.input?.addEventListener('input', () => {

        dom.input.style.height = 'auto';

        dom.input.style.height = `${dom.input.scrollHeight}px`;

    });

}