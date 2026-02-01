<?php
/**
 * MessageController - Contrôleur de messagerie interne
 * 
 * Gère la messagerie entre utilisateurs
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class MessageController extends Controller {
    /**
     * Modèles
     */
    private $conversationModel;
    private $messageModel;
    
    /**
     * Constructeur
     */
    public function __construct() {
        parent::__construct();
        $this->conversationModel = $this->model('Conversation');
        $this->messageModel = $this->model('Message');
    }
    
    /**
     * Liste les conversations
     * 
     * @return void
     */
    public function index() {
        $this->requireAuth();
        
        $conversations = $this->conversationModel->getUserConversations($_SESSION['user_id']);
        
        $data = [
            'title' => 'Mes conversations',
            'conversations' => $conversations
        ];
        
        $this->view('message/conversations', $data);
    }
    
    /**
     * Affiche une conversation (chat)
     * 
     * @param int $id ID de la conversation
     * @return void
     */
    public function chat($id) {
        $this->requireAuth();
        
        // Vérifier que l'utilisateur appartient à la conversation
        if (!$this->conversationModel->belongsToUser($id, $_SESSION['user_id'])) {
            $this->setFlashMessage('Conversation non trouvée.', 'danger');
            $this->redirect('message');
        }
        
        $conversation = $this->conversationModel->getWithInterlocutor($id, $_SESSION['user_id']);
        $messages = $this->messageModel->getByConversation($id);
        
        // Marquer les messages comme lus
        $this->messageModel->markAsRead($id, $_SESSION['user_id']);
        
        $data = [
            'title' => 'Conversation avec ' . $conversation['interlocuteur_nom'],
            'conversation' => $conversation,
            'messages' => $messages,
            'csrf_token' => generate_csrf_token()
        ];
        
        $this->view('message/chat', $data);
    }
    
    /**
     * Nouvelle conversation avec un utilisateur
     * 
     * @param int $userId ID de l'utilisateur
     * @return void
     */
    public function nouvelle($userId) {
        $this->requireAuth();
        
        // Vérifier que l'utilisateur existe
        $userModel = $this->model('User');
        $user = $userModel->getUserById($userId);
        
        if (!$user || $userId == $_SESSION['user_id']) {
            $this->setFlashMessage('Utilisateur non trouvé.', 'danger');
            $this->redirect('');
        }
        
        // Créer ou récupérer la conversation
        $conversationId = $this->conversationModel->getOrCreateConversation($_SESSION['user_id'], $userId);
        
        if (!$conversationId) {
            $this->setFlashMessage('Erreur lors de la création de la conversation.', 'danger');
            $this->redirect('');
        }
        
        $this->redirect('message/chat/' . $conversationId);
    }
    
    /**
     * Envoie un message
     * 
     * @param int $conversationId ID de la conversation
     * @return void
     */
    public function send($conversationId) {
        $this->requireAuth();
        
        if (!Router::isPost()) {
            $this->redirect('message/chat/' . $conversationId);
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken()) {
            $this->json(['success' => false, 'message' => 'Erreur de sécurité'], 400);
        }
        
        // Vérifier que l'utilisateur appartient à la conversation
        if (!$this->conversationModel->belongsToUser($conversationId, $_SESSION['user_id'])) {
            $this->json(['success' => false, 'message' => 'Conversation non trouvée'], 404);
        }
        
        $contenu = $this->post('contenu');
        
        if (empty($contenu)) {
            $this->json(['success' => false, 'message' => 'Le message ne peut pas être vide'], 400);
        }
        
        $messageId = $this->messageModel->send($conversationId, $_SESSION['user_id'], $contenu);
        
        if (!$messageId) {
            $this->json(['success' => false, 'message' => 'Erreur lors de l\'envoi'], 500);
        }
        
        // Si requête AJAX, retourner JSON
        if (Router::isAjax()) {
            $message = $this->messageModel->findById($messageId);
            $message['expediteur_nom'] = $_SESSION['user_nom'];
            $this->json(['success' => true, 'message' => $message]);
        }
        
        $this->redirect('message/chat/' . $conversationId);
    }
    
    /**
     * Récupère les nouveaux messages (polling)
     * 
     * @param int $conversationId ID de la conversation
     * @return void
     */
    public function poll($conversationId) {
        $this->requireAuth();
        
        // Vérifier que l'utilisateur appartient à la conversation
        if (!$this->conversationModel->belongsToUser($conversationId, $_SESSION['user_id'])) {
            $this->json(['success' => false], 403);
        }
        
        $lastMessageId = $this->get('last_message_id', 0);
        $messages = $this->messageModel->getNewMessages($conversationId, $lastMessageId);
        
        // Marquer comme lus
        if (!empty($messages)) {
            $this->messageModel->markAsRead($conversationId, $_SESSION['user_id']);
        }
        
        $this->json([
            'success' => true,
            'messages' => $messages
        ]);
    }
    
    /**
     * Compte les messages non lus
     * 
     * @return void
     */
    public function unreadCount() {
        $this->requireAuth();
        
        $count = $this->messageModel->countUnread($_SESSION['user_id']);
        
        $this->json(['count' => $count]);
    }
}
