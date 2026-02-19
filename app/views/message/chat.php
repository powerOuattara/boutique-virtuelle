<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Chat' ?></title>
    <link rel="stylesheet" href="<?= defined('ASSETS_URL') ? ASSETS_URL : BASE_URL . '/assets' ?>/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="chat-container">
    <div class="chat-header">
        <a href="<?= BASE_URL ?>/message" class="back-button">
            ← Retour
        </a>
        <div class="chat-user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($conversation['interlocuteur_nom'], 0, 1)) ?>
            </div>
            <div>
                <h2><?= escape($conversation['interlocuteur_nom']) ?></h2>
                <p class="user-role"><?= escape($conversation['interlocuteur_role']) ?></p>
            </div>
        </div>
    </div>
    
    <div class="chat-messages" id="chatMessages">
        <?php if (empty($messages)): ?>
            <div class="no-messages">
                <p>Aucun message pour le moment</p>
                <p class="help-text">Envoyez un message pour démarrer la conversation</p>
            </div>
        <?php else: ?>
            <?php foreach ($messages as $message): ?>
                <div class="message <?= $message['expediteur_id'] == $_SESSION['user_id'] ? 'message-sent' : 'message-received' ?>" data-message-id="<?= $message['id'] ?>">
                    <div class="message-bubble">
                        <p class="message-content"><?= nl2br(escape($message['contenu'])) ?></p>
                        <p class="message-time"><?= format_date($message['date_envoi'], 'H:i') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div class="chat-input-container">
        <form id="messageForm" class="message-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <input type="hidden" name="conversation_id" value="<?= $conversation['id'] ?>">
            
            <textarea 
                id="messageInput" 
                name="contenu" 
                class="message-input" 
                placeholder="Écrivez votre message..."
                rows="1"
                required
            ></textarea>
            
            <button type="submit" class="send-button">
                Envoyer →
            </button>
        </form>
    </div>
</div>

<style>
body {
    margin: 0;
    padding: 0;
}

.chat-container {
    height: 100vh;
    display: flex;
    flex-direction: column;
    background: var(--bg-secondary);
}

.chat-header {
    background: var(--bg-primary);
    padding: var(--spacing-lg);
    box-shadow: var(--shadow-md);
    display: flex;
    align-items: center;
    gap: var(--spacing-lg);
}

.back-button {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
}

.chat-user-info {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.chat-user-info h2 {
    margin: 0;
    font-size: 1.125rem;
}

.user-role {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin: 0;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: var(--spacing-lg);
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
}

.no-messages {
    text-align: center;
    padding: var(--spacing-2xl);
    color: var(--text-secondary);
}

.message {
    display: flex;
}

.message-sent {
    justify-content: flex-end;
}

.message-received {
    justify-content: flex-start;
}

.message-bubble {
    max-width: 70%;
    padding: var(--spacing-md);
    border-radius: var(--radius-md);
}

.message-sent .message-bubble {
    background: var(--primary-color);
    color: white;
    border-bottom-right-radius: 4px;
}

.message-received .message-bubble {
    background: var(--bg-primary);
    border-bottom-left-radius: 4px;
}

.message-content {
    margin: 0 0 var(--spacing-xs) 0;
    word-wrap: break-word;
}

.message-time {
    font-size: 0.75rem;
    margin: 0;
    opacity: 0.7;
}

.chat-input-container {
    background: var(--bg-primary);
    padding: var(--spacing-lg);
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
}

.message-form {
    display: flex;
    gap: var(--spacing-md);
    align-items: flex-end;
}

.message-input {
    flex: 1;
    padding: var(--spacing-md);
    border: 2px solid var(--bg-secondary);
    border-radius: var(--radius-md);
    font-family: inherit;
    font-size: 1rem;
    resize: none;
    max-height: 120px;
}

.message-input:focus {
    outline: none;
    border-color: var(--primary-color);
}

.send-button {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: var(--spacing-md) var(--spacing-xl);
    border-radius: var(--radius-md);
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition-fast);
}

.send-button:hover {
    background: var(--primary-dark);
}

.send-button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .message-bubble {
        max-width: 85%;
    }
}
</style>

<script>
const chatMessages = document.getElementById('chatMessages');
const messageForm = document.getElementById('messageForm');
const messageInput = document.getElementById('messageInput');
const conversationId = <?= $conversation['id'] ?>;
let lastMessageId = <?= !empty($messages) ? end($messages)['id'] : 0 ?>;
let pollingInterval;

// Auto-scroll vers le bas
function scrollToBottom() {
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Scroll initial
scrollToBottom();

// Auto-expand textarea
messageInput.addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = (this.scrollHeight) + 'px';
});

// Soumettre le formulaire
messageForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const sendButton = this.querySelector('.send-button');
    
    sendButton.disabled = true;
    
    try {
        const response = await fetch('<?= BASE_URL ?>/message/send/' + conversationId, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Ajouter le message à l'interface
            addMessage(data.message, true);
            messageInput.value = '';
            messageInput.style.height = 'auto';
            scrollToBottom();
        }
    } catch (error) {
        console.error('Erreur:', error);
    } finally {
        sendButton.disabled = false;
        messageInput.focus();
    }
});

// Ajouter un message à l'interface
function addMessage(message, isSent) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message ' + (isSent ? 'message-sent' : 'message-received');
    messageDiv.dataset.messageId = message.id;
    
    messageDiv.innerHTML = `
        <div class="message-bubble">
            <p class="message-content">${escapeHtml(message.contenu).replace(/\n/g, '<br>')}</p>
            <p class="message-time">${formatTime(message.date_envoi)}</p>
        </div>
    `;
    
    chatMessages.appendChild(messageDiv);
    scrollToBottom();
}

// Polling pour les nouveaux messages
function pollMessages() {
    fetch(`<?= BASE_URL ?>/message/poll/${conversationId}?last_message_id=${lastMessageId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.messages.length > 0) {
            data.messages.forEach(message => {
                addMessage(message, false);
                lastMessageId = message.id;
            });
        }
    })
    .catch(error => console.error('Erreur de polling:', error));
}

// Démarrer le polling
pollingInterval = setInterval(pollMessages, 3000); // Toutes les 3 secondes

// Arrêter le polling quand on quitte la page
window.addEventListener('beforeunload', function() {
    clearInterval(pollingInterval);
});

// Fonctions utilitaires
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatTime(datetime) {
    const date = new Date(datetime);
    return date.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
}
</script>
</body>
</html>

<?php 
$content = ob_get_clean();
// Ne pas inclure le layout principal pour le chat
echo $content;
?>
