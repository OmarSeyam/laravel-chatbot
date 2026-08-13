export async function sendMessage(payload) {
    // TODO: point this at the route in your app that calls
    // App\Ai\Services\ChatService::ask() and returns its result as JSON —
    // see the README's "UI" section for an example route/controller.
    const response = await fetch('add the fetch URL here', {
        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .content,
        },

        body: JSON.stringify(payload),
    });

    if (!response.ok) {
        throw new Error('Failed to send message.');
    }

    const result = await response.json();

    return result;
}