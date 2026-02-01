<?php ob_start(); ?>

<div class="container">
    <h1>💬 Mes Conversations</h1>
    
    <?php if (empty($conversations)): ?>
        <div class="empty-state">
            <div class="empty-icon">💬</div>
            <h3>Aucune conversation</h3>
            <p>Vous n'avez pas encore de conversations.</p>
            <p class="help-text">Contactez un vendeur depuis la page d'un produit pour démarrer une conversation.</p>
        </div>
    <?php else: ?>
        <div class="conversations-list">
            <?php foreach ($conversations as $conv): ?>
                <a href="<?= BASE_URL ?>/message/chat/<?= $conv['id'] ?>" class="conversation-item <?= $conv['messages_non_lus'] > 0 ? 'has-unread' : '' ?>">
                    <div class="conv-avatar">
                        <?= strtoupper(substr($conv['interlocuteur_nom'], 0, 1)) ?>
                    </div>
                    
                    <div class="conv-info">
                        <div class="conv-header">
                            <h3><?= escape($conv['interlocuteur_nom']) ?></h3>
                            <?php if ($conv['messages_non_lus'] > 0): ?>
                                <span class="unread-badge"><?= $conv['messages_non_lus'] ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <p class="conv-last-message">
                            <?php if ($conv['dernier_message']): ?>
                                <?= escape(substr($conv['dernier_message'], 0, 60)) . (strlen($conv['dernier_message']) > 60 ? '...' : '') ?>
                            <?php else: ?>
                                <em>Aucun message</em>
                            <?php endif; ?>
                        </p>
                        
                        <?php if ($conv['date_dernier_message']): ?>
                            <p class="conv-date"><?= format_date($conv['date_dernier_message'], 'd/m/Y H:i') ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="conv-arrow">
                        →
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.conversations-list {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
}

.conversation-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    padding: var(--spacing-lg);
    background: var(--bg-primary);
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-sm);
    text-decoration: none;
    color: var(--text-primary);
    transition: var(--transition-fast);
    border: 2px solid transparent;
}

.conversation-item:hover {
    box-shadow: var(--shadow-md);
    transform: translateX(5px);
    border-color: var(--primary-color);
}

.conversation-item.has-unread {
    border-left: 4px solid var(--primary-color);
    background: rgba(37, 99, 235, 0.02);
}

.conv-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    font-weight: 700;
}

.conv-info {
    flex: 1;
}

.conv-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-xs);
}

.conv-header h3 {
    font-size: 1.125rem;
    margin: 0;
}

.unread-badge {
    background: var(--danger);
    color: white;
    padding: 2px 8px;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 700;
}

.conv-last-message {
    color: var(--text-secondary);
    margin-bottom: var(--spacing-xs);
    font-size: 0.875rem;
}

.conv-date {
    font-size: 0.75rem;
    color: var(--text-light);
}

.conv-arrow {
    font-size: 1.5rem;
    color: var(--text-secondary);
}

.help-text {
    margin-top: var(--spacing-md);
    color: var(--text-secondary);
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>
