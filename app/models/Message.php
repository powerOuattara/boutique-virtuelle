<?php
/**
 * Modèle Message - Gestion des messages
 * 
 * Gère les messages dans les conversations
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

// Charger le modèle Conversation
require_once APP_PATH . '/models/Conversation.php';

class Message extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'message';
    
    /**
     * Envoie un message dans une conversation
     * 
     * @param int $conversationId ID de la conversation
     * @param int $expediteurId ID de l'expéditeur
     * @param string $contenu Contenu du message
     * @return int|false ID du message ou false
     */
    public function send($conversationId, $expediteurId, $contenu) {
        try {
            $messageId = $this->create([
                'conversation_id' => $conversationId,
                'expediteur_id' => $expediteurId,
                'contenu' => $contenu,
                'lu' => 0
            ]);
            
            if ($messageId) {
                // Mettre à jour le dernier message de la conversation
                $conversationModel = new Conversation();
                $conversationModel->updateLastMessage($conversationId, $messageId);
            }
            
            return $messageId;
        } catch (PDOException $e) {
            $this->logError("send", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère les messages d'une conversation
     * 
     * @param int $conversationId ID de la conversation
     * @param int $limit Limite de messages
     * @return array Liste des messages
     */
    public function getByConversation($conversationId, $limit = 100) {
        $sql = "SELECT m.*, u.nom as expediteur_nom, u.role as expediteur_role
                FROM {$this->table} m
                INNER JOIN utilisateur u ON m.expediteur_id = u.id
                WHERE m.conversation_id = :conversation_id
                ORDER BY m.date_envoi ASC
                LIMIT :limit";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getByConversation", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère les nouveaux messages depuis un certain ID
     * 
     * @param int $conversationId ID de la conversation
     * @param int $lastMessageId Dernier ID de message connu
     * @return array Liste des nouveaux messages
     */
    public function getNewMessages($conversationId, $lastMessageId = 0) {
        $sql = "SELECT m.*, u.nom as expediteur_nom, u.role as expediteur_role
                FROM {$this->table} m
                INNER JOIN utilisateur u ON m.expediteur_id = u.id
                WHERE m.conversation_id = :conversation_id
                AND m.id > :last_message_id
                ORDER BY m.date_envoi ASC";
        
        return $this->query($sql, [
            ':conversation_id' => $conversationId,
            ':last_message_id' => $lastMessageId
        ]);
    }
    
    /**
     * Marque les messages d'une conversation comme lus
     * 
     * @param int $conversationId ID de la conversation
     * @param int $userId ID de l'utilisateur (destinataire)
     * @return bool True si succès
     */
    public function markAsRead($conversationId, $userId) {
        $sql = "UPDATE {$this->table}
                SET lu = 1
                WHERE conversation_id = :conversation_id
                AND expediteur_id != :user_id
                AND lu = 0";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->logError("markAsRead", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Compte les messages non lus d'un utilisateur
     * 
     * @param int $userId ID de l'utilisateur
     * @return int Nombre de messages non lus
     */
    public function countUnread($userId) {
        $sql = "SELECT COUNT(*) as total
                FROM {$this->table} m
                INNER JOIN conversation c ON m.conversation_id = c.id
                WHERE (c.utilisateur1_id = :user_id OR c.utilisateur2_id = :user_id)
                AND m.expediteur_id != :user_id
                AND m.lu = 0";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            $this->logError("countUnread", $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Supprime un message
     * 
     * @param int $id ID du message
     * @param int $userId ID de l'utilisateur (doit être l'expéditeur)
     * @return bool True si succès
     */
    public function deleteByUser($id, $userId) {
        $message = $this->findById($id);
        
        if (!$message || $message['expediteur_id'] != $userId) {
            return false;
        }
        
        return $this->delete($id);
    }
}
