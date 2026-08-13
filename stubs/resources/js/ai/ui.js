import dom from './dom';
import { marked } from 'marked';
import hljs from 'highlight.js';
import DOMPurify from 'dompurify';

marked.setOptions({
    breaks: true,
    gfm: true,
});

export function openDrawer() {
    if (!dom.drawer || !dom.overlay) {
        return;
    }

    dom.drawer.classList.remove('translate-x-full');
    dom.overlay.classList.remove('hidden');
}

export function closeDrawer() {
    if (!dom.drawer || !dom.overlay) {
        return;
    }

    dom.drawer.classList.add('translate-x-full');
    dom.overlay.classList.add('hidden');
}

export function showTyping() {
    if (!dom.typing) {
        return;
    }

    dom.typing.classList.remove('hidden');
    scrollBottom();
}

export function hideTyping() {
    if (!dom.typing) {
        return;
    }

    dom.typing.classList.add('hidden');
}

export function scrollBottom() {
    if (!dom.messages) {
        return;
    }

    dom.messages.scrollTop = dom.messages.scrollHeight;
}

function createBubble(content, isUser = false) {

    const wrapper = document.createElement('div');

    wrapper.className = isUser
        ? 'flex justify-end'
        : 'flex';

    const bubble = document.createElement('div');

    bubble.className = isUser
        ? 'max-w-[90%] rounded-xl rounded-tr-sm bg-primary px-4 py-3 text-on-primary shadow-sm'
        : 'ai-assistant-bubble max-w-[90%] rounded-xl rounded-tl-sm px-4 py-3 shadow-sm';

    const text = document.createElement('div');

    text.className = isUser
        ? 'prose prose-invert prose-sm max-w-none'
        : 'prose prose-sm max-w-none ai-assistant-copy';

    text.innerHTML = DOMPurify.sanitize(
        marked.parse(content ?? '')
    );

    bubble.appendChild(text);

    bubble.querySelectorAll('pre code').forEach(block => {
        hljs.highlightElement(block);
    });

    wrapper.appendChild(bubble);

    return wrapper;
}

export function appendUserMessage(content) {
    if (!dom.messages) {
        return;
    }

    dom.empty?.remove();

    dom.messages.appendChild(
        createBubble(content, true)
    );

    scrollBottom();
}

export function appendAssistantMessage(content) {
    if (!dom.messages) {
        return;
    }

    dom.empty?.remove();

    dom.messages.appendChild(
        createBubble(content)
    );

    scrollBottom();
}

export function appendStructuredMessage(post) {

    // Assuming your data has title and content properties, you can format it as needed
    // For example, you can create a markdown string with the title and content

    appendAssistantMessage(
        `# ${post.title}\n\n${post.content}`
    );
}

export function setLoading(loading) {
    if (!dom.input || !dom.sendButton) {
        return;
    }

    dom.input.disabled = loading;
    dom.sendButton.disabled = loading;

    if (loading) {

        dom.sendButton.innerHTML = `
            <svg class="h-5 w-5 animate-spin"
                 xmlns="http://www.w3.org/2000/svg"
                 fill="none"
                 viewBox="0 0 24 24">

                <circle
                    class="opacity-25"
                    cx="12"
                    cy="12"
                    r="10"
                    stroke="currentColor"
                    stroke-width="4"/>

                <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8v8z"/>
            </svg>
        `;

        return;
    }

    dom.sendButton.innerHTML = '<span class="material-symbols-outlined">arrow_forward</span>';
}

export function fillForm(post) {

    // Fill the form with the current state values
    // Here is an example of how you might fill the form fields based on the state values

    if (!post) {
        return;
    }

    if (dom.title) {
        dom.title.value = post.title;
    }

    const editor = window.tinymce?.get('mytextarea');

    if (editor) {

        editor.setContent(
            marked.parse(post.content)
        );

        return;
    }

    if (dom.content) {
        dom.content.value = post.content;
    }
}
