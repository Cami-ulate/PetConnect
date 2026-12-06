(() => {
    const chat = document.getElementById('chatMensajes');
    const form = document.getElementById('chatFormulario');
    const textarea = document.getElementById('contenido');
    const sendButton = document.getElementById('chatEnviar');
    const errorBox = document.getElementById('chatError');

    if (!chat || !form || !textarea || !sendButton) return;

    const conversationId = chat.dataset.conversationId;
    const currentUser = Number(chat.dataset.currentUser);
    const apiUrl = chat.dataset.apiUrl;
    const csrf = chat.dataset.csrf;
    let lastMessageId = Number(chat.dataset.lastMessageId || 0);
    let polling = false;

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    function appendMessage(message) {
        const id = Number(message.id_mensaje);
        if (!id || chat.querySelector(`[data-message-id="${id}"]`)) return;

        const emptyState = document.getElementById('chatVacio');
        if (emptyState) emptyState.remove();

        const mine = Number(message.id_usuario_emisor) === currentUser;
        const row = document.createElement('div');
        row.className = `chat-fila ${mine ? 'chat-fila-mio' : 'chat-fila-otro'}`;
        row.dataset.messageId = String(id);

        const bubble = document.createElement('div');
        bubble.className = `chat-burbuja ${mine ? 'chat-burbuja-mia' : 'chat-burbuja-otra'}`;

        const content = document.createElement('p');
        content.textContent = message.contenido;

        const time = document.createElement('time');
        const date = new Date(String(message.fecha_envio).replace(' ', 'T'));
        time.textContent = Number.isNaN(date.getTime())
            ? ''
            : date.toLocaleString('es-CR', {
                day: '2-digit', month: '2-digit', year: 'numeric',
                hour: '2-digit', minute: '2-digit', hour12: false
            });

        bubble.append(content, time);
        row.appendChild(bubble);
        chat.appendChild(row);
        lastMessageId = Math.max(lastMessageId, id);
        chat.dataset.lastMessageId = String(lastMessageId);
        chat.scrollTop = chat.scrollHeight;
    }

    async function refreshMessages() {
        if (polling || document.hidden) return;
        polling = true;
        try {
            const url = `${apiUrl}?id_conversacion=${encodeURIComponent(conversationId)}&desde=${lastMessageId}`;
            const response = await fetch(url, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            const data = await response.json();
            if (!response.ok || !data.ok) {
                if (response.status === 401) showError('Tu sesión terminó. Inicia sesión nuevamente.');
                return;
            }
            data.messages.forEach(appendMessage);
        } catch (error) {
            // Un fallo temporal de red no interrumpe el chat; se reintentará en el siguiente ciclo.
        } finally {
            polling = false;
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearError();

        const content = textarea.value.trim();
        if (!content) {
            showError('Escribe un mensaje antes de enviarlo.');
            return;
        }

        const body = new FormData(form);
        sendButton.disabled = true;
        sendButton.textContent = 'Enviando...';

        try {
            const response = await fetch(`${apiUrl}?id_conversacion=${encodeURIComponent(conversationId)}`, {
                method: 'POST',
                body,
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });
            const data = await response.json();

            if (!response.ok || !data.ok) {
                showError(data.error || 'No se pudo enviar el mensaje.');
                return;
            }

            data.messages.forEach(appendMessage);
            textarea.value = '';
            textarea.focus();
        } catch (error) {
            showError('No se pudo conectar. Revisa tu conexión e inténtalo nuevamente.');
        } finally {
            sendButton.disabled = false;
            sendButton.textContent = 'Enviar';
        }
    });

    chat.scrollTop = chat.scrollHeight;
    window.setInterval(refreshMessages, 2500);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) refreshMessages();
    });
})();
