<?php
/**
 * Modèle Conversation - Gestion des conversations
 * 
 * Gère les conversations entre utilisateurs
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class Conversation extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'conversation';
    
    /**
     * Crée ou récupère une conversation entre deux utilisateurs
     * 
     * @param int $user1Id ID du premier utilisateur
     * @param int $user2Id ID du deuxième utilisateur
     * @return int|false ID de la conversation ou false
     */
    public function getOrCreateConversation($user1Id, $user2Id) {
        // S'assurer que user1 < user2 pour cohérence
        if ($user1Id > $user2Id) {
            $temp = $user1Id;
            $user1Id = $user2Id;
            $user2Id = $temp;
        }
        
        // Chercher une conversation existante
        $existing = $this->findOne([
            'utilisateur1_id' => $user1Id,
            'utilisateur2_id' => $user2Id
        ]);
        
        if ($existing) {
            return $existing['id'];
        }
        
        // Créer une nouvelle conversation
        try {
            $conversationId = $this->create([
                'utilisateur1_id' => $user1Id,
                'utilisateur2_id' => $user2Id,
                'statut' => STATUT_CONVERSATION_OUVERTE
            ]);
            
            return $conversationId;
        } catch (PDOException $e) {
            $this->logError("getOrCreateConversation", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère les conversations d'un utilisateur
     * 
     * @param int $userId ID de l'utilisateur
     * @return array Liste des conversations
     */
    public function getUserConversations($userId) {
        $sql = "SELECT c.*, 
                       CASE 
                           WHEN c.utilisateur1_id = :user_id THEN u2.nom
                           ELSE u1.nom
                       END as interlocuteur_nom,
                       CASE 
                           WHEN c.utilisateur1_id = :user_id THEN u2.id
                           ELSE u1.id
                       END as interlocuteur_id,
                       CASE 
                           WHEN c.utilisateur1_id = :user_id THEN u2.role
                           ELSE u1.role
                       END as interlocuteur_role,
                       m.contenu as dernier_message,
                       m.date_envoi as date_dernier_message,
                       (SELECT COUNT(*) FROM message 
                        WHERE conversation_id = c.id 
                        AND lu = 0 
                        AND expediteur_id != :user_id) as messages_non_lus
                FROM {$this->table} c
                INNER JOIN utilisateur u1 ON c.utilisateur1_id = u1.id
                INNER JOIN utilisateur u2 ON c.utilisateur2_id = u2.id
                LEFT JOIN message m ON c.dernier_message_id = m.id
                WHERE (c.utilisateur1_id = :user_id OR c.utilisateur2_id = :user_id)
                AND c.statut = :statut
                ORDER BY m.date_envoi DESC, c.date_creation DESC";
        
        return $this->query($sql, [
            ':user_id' => $userId,
            ':statut' => STATUT_CONVERSATION_OUVERTE
        ]);
    }
    
    /**
     * Récupère une conversation avec les détails de l'interlocuteur
     * 
     * @param int $conversationId ID de la conversation
     * @param int $userId ID de l'utilisateur actuel
     * @return array|false Conversation ou false
     */
    public function getWithInterlocutor($conversationId, $userId) {
        $sql = "SELECT c.*, 
                       CASE 
                           WHEN c.utilisateur1_id = :user_id THEN u2.nom
                           ELSE u1.nom
                       END as interlocuteur_nom,
                       CASE 
                           WHEN c.utilisateur1_id = :user_id THEN u2.id
                           ELSE u1.id
                       END as interlocuteur_id,
                       CASE 
                           WHEN c.utilisateur1_id = :user_id THEN u2.role
                           ELSE u1.role
                       END as interlocuteur_role
                FROM {$this->table} c
                INNER JOIN utilisateur u1 ON c.utilisateur1_id = u1.id
                INNER JOIN utilisateur u2 ON c.utilisateur2_id = u2.id
                WHERE c.id = :conversation_id
                AND (c.utilisateur1_id = :user_id OR c.utilisateur2_id = :user_id)";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->logError("getWithInterlocutor", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Met à jour le dernier message de la conversation
     * 
     * @param int $conversationId ID de la conversation
     * @param int $messageId ID du message
     * @return bool True si succès
     */
    public function updateLastMessage($conversationId, $messageId) {
        return $this->update($conversationId, ['dernier_message_id' => $messageId]);
    }
    
    /**
     * Vérifie si un utilisateur appartient à une conversation
     * 
     * @param int $conversationId ID de la conversation
     * @param int $userId ID de l'utilisateur
     * @return bool True si appartient
     */
    public function belongsToUser($conversationId, $userId) {
        $conversation = $this->findById($conversationId);
        
        if (!$conversation) {
            return false;
        }
        
        return $conversation['utilisateur1_id'] == $userId || 
               $conversation['utilisateur2_id'] == $userId;
    }
    
    /**
     * Ferme une conversation
     * 
     * @param int $id ID de la conversation
     * @return bool True si succès
     */
    public function close($id) {
        return $this->update($id, ['statut' => STATUT_CONVERSATION_FERMEE]);
    }
    
    /**
     * Compte les conversations avec messages non lus
     * 
     * @param int $userId ID de l'utilisateur
     * @return int Nombre de conversations
     */
    public function countUnread($userId) {
        $sql = "SELECT COUNT(DISTINCT c.id) as total
                FROM {$this->table} c
                INNER JOIN message m ON c.id = m.conversation_id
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
}
