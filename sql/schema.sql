-- ============================================
-- SCHEMA SQL COMPLET - BOUTIQUE VIRTUELLE BF
-- Version: 1.0.0
-- Date: 2026-01-11
-- ============================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS boutique_virtuelle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boutique_virtuelle;

-- ============================================
-- TABLE: utilisateur
-- Description: Stocke les informations des utilisateurs (acheteurs et commerçants)
-- ============================================
CREATE TABLE utilisateur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    role ENUM('ACHETEUR', 'COMMERCANT') NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
    actif BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: plan_abonnement
-- Description: Définit les différents plans d'abonnement pour les commerçants
-- ============================================
CREATE TABLE plan_abonnement (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    duree_jours INT NOT NULL,
    max_produits INT DEFAULT NULL,
    actif BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: souscription
-- Description: Gère les souscriptions des commerçants aux plans d'abonnement
-- ============================================
CREATE TABLE souscription (
    id INT PRIMARY KEY AUTO_INCREMENT,
    commercant_id INT NOT NULL,
    plan_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut ENUM('ACTIVE', 'EXPIREE', 'ANNULEE') DEFAULT 'ACTIVE',
    renouvellement_auto BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (commercant_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES plan_abonnement(id),
    INDEX idx_commercant (commercant_id),
    INDEX idx_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: produit
-- Description: Catalogue des produits mis en vente par les commerçants
-- ============================================
CREATE TABLE produit (
    id INT PRIMARY KEY AUTO_INCREMENT,
    commercant_id INT NOT NULL,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    actif BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (commercant_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_commercant (commercant_id),
    INDEX idx_actif (actif),
    INDEX idx_prix (prix)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: stock
-- Description: Gestion des stocks pour chaque produit
-- ============================================
CREATE TABLE stock (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produit_id INT UNIQUE NOT NULL,
    quantite_disponible INT DEFAULT 0,
    quantite_minimum INT DEFAULT 5,
    derniere_maj DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produit(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: commande
-- Description: Enregistre les commandes passées par les acheteurs
-- ============================================
CREATE TABLE commande (
    id INT PRIMARY KEY AUTO_INCREMENT,
    acheteur_id INT NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('EN_ATTENTE', 'CONFIRMEE', 'LIVREE', 'ANNULEE') DEFAULT 'EN_ATTENTE',
    montant_total DECIMAL(10,2) NOT NULL,
    adresse_livraison TEXT NOT NULL,
    date_confirmation DATETIME,
    FOREIGN KEY (acheteur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_acheteur (acheteur_id),
    INDEX idx_statut (statut),
    INDEX idx_date (date_commande)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: ligne_commande
-- Description: Détails des produits dans chaque commande
-- ============================================
CREATE TABLE ligne_commande (
    id INT PRIMARY KEY AUTO_INCREMENT,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    sous_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commande(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produit(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: paiement
-- Description: Enregistre les transactions de paiement
-- ============================================
CREATE TABLE paiement (
    id INT PRIMARY KEY AUTO_INCREMENT,
    montant DECIMAL(10,2) NOT NULL,
    date_paiement DATETIME DEFAULT CURRENT_TIMESTAMP,
    methode ENUM('ORANGE_MONEY', 'MOOV_MONEY', 'LIVRAISON') NOT NULL,
    numero_telephone VARCHAR(20),
    numero_transaction VARCHAR(100),
    statut ENUM('EN_ATTENTE', 'SUCCES', 'ECHEC', 'REMBOURSEMENT') DEFAULT 'EN_ATTENTE',
    commande_id INT,
    souscription_id INT,
    FOREIGN KEY (commande_id) REFERENCES commande(id),
    FOREIGN KEY (souscription_id) REFERENCES souscription(id),
    INDEX idx_statut (statut),
    CHECK (commande_id IS NOT NULL OR souscription_id IS NOT NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: conversation
-- Description: Gère les conversations entre acheteurs et commerçants
-- ============================================
CREATE TABLE conversation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    acheteur_id INT NOT NULL,
    commercant_id INT NOT NULL,
    sujet VARCHAR(200),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('OUVERTE', 'FERMEE') DEFAULT 'OUVERTE',
    FOREIGN KEY (acheteur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    FOREIGN KEY (commercant_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_participants (acheteur_id, commercant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: message
-- Description: Stocke les messages échangés dans les conversations
-- ============================================
CREATE TABLE message (
    id INT PRIMARY KEY AUTO_INCREMENT,
    conversation_id INT NOT NULL,
    expediteur_id INT NOT NULL,
    contenu TEXT NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    lu BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (conversation_id) REFERENCES conversation(id) ON DELETE CASCADE,
    FOREIGN KEY (expediteur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_conversation (conversation_id),
    INDEX idx_date (date_envoi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DONNÉES DE TEST
-- ============================================

-- Insertion des plans d'abonnement
INSERT INTO plan_abonnement (nom, description, prix, duree_jours, max_produits, actif) VALUES
('Basic', 'Plan de base pour démarrer votre activité', 5000, 30, 10, TRUE),
('Pro', 'Plan professionnel avec plus de produits', 15000, 30, 50, TRUE),
('Premium', 'Plan illimité pour les grandes boutiques', 30000, 30, NULL, TRUE);

-- Insertion d'utilisateurs de test
-- Mot de passe pour tous: "password123" (hashé avec bcrypt cost 12)
INSERT INTO utilisateur (nom, email, mot_de_passe_hash, role, telephone, adresse, actif) VALUES
('Ouattara Moussa', 'moussa@acheteur.bf', '$2y$12$LQv3c1yycEi3SL6/Qr3Ppe5xLqtNK0qK0qK0qK0qK0qK0qK0qK0qK', 'ACHETEUR', '+226 70 12 34 56', 'Ouagadougou, Secteur 15', TRUE),
('Traoré Aminata', 'aminata@commercant.bf', '$2y$12$LQv3c1yycEi3SL6/Qr3Ppe5xLqtNK0qK0qK0qK0qK0qK0qK0qK0qK', 'COMMERCANT', '+226 71 23 45 67', 'Bobo-Dioulasso, Centre-ville', TRUE),
('Sawadogo Ibrahim', 'ibrahim@commercant.bf', '$2y$12$LQv3c1yycEi3SL6/Qr3Ppe5xLqtNK0qK0qK0qK0qK0qK0qK0qK0qK', 'COMMERCANT', '+226 72 34 56 78', 'Ouagadougou, Gounghin', TRUE);

-- Note: Les mots de passe ci-dessus sont des exemples. 
-- En production, utilisez password_hash() en PHP pour générer les vrais hashs.

-- ============================================
-- VUES UTILES
-- ============================================

-- Vue pour les produits avec informations du commerçant
CREATE OR REPLACE VIEW vue_produits_complets AS
SELECT 
    p.id,
    p.nom,
    p.description,
    p.prix,
    p.image_url,
    p.date_ajout,
    p.actif,
    u.nom AS commercant_nom,
    u.email AS commercant_email,
    u.telephone AS commercant_telephone,
    COALESCE(s.quantite_disponible, 0) AS stock_disponible
FROM produit p
INNER JOIN utilisateur u ON p.commercant_id = u.id
LEFT JOIN stock s ON p.id = s.produit_id
WHERE p.actif = TRUE;

-- Vue pour les commandes avec détails
CREATE OR REPLACE VIEW vue_commandes_completes AS
SELECT 
    c.id,
    c.date_commande,
    c.statut,
    c.montant_total,
    c.adresse_livraison,
    u.nom AS acheteur_nom,
    u.email AS acheteur_email,
    u.telephone AS acheteur_telephone,
    COUNT(lc.id) AS nombre_articles
FROM commande c
INNER JOIN utilisateur u ON c.acheteur_id = u.id
LEFT JOIN ligne_commande lc ON c.id = lc.commande_id
GROUP BY c.id;

-- ============================================
-- TRIGGERS
-- ============================================

-- Trigger pour mettre à jour automatiquement le statut de souscription
DELIMITER //
CREATE TRIGGER update_souscription_status
BEFORE UPDATE ON souscription
FOR EACH ROW
BEGIN
    IF NEW.date_fin < CURDATE() AND NEW.statut = 'ACTIVE' THEN
        SET NEW.statut = 'EXPIREE';
    END IF;
END//
DELIMITER ;

-- Trigger pour décrémenter le stock après une commande
DELIMITER //
CREATE TRIGGER decrement_stock_after_order
AFTER INSERT ON ligne_commande
FOR EACH ROW
BEGIN
    UPDATE stock 
    SET quantite_disponible = quantite_disponible - NEW.quantite
    WHERE produit_id = NEW.produit_id;
END//
DELIMITER ;

-- ============================================
-- PROCÉDURES STOCKÉES UTILES
-- ============================================

-- Procédure pour obtenir les statistiques d'un commerçant
DELIMITER //
CREATE PROCEDURE get_commercant_stats(IN p_commercant_id INT)
BEGIN
    SELECT 
        COUNT(DISTINCT p.id) AS total_produits,
        COUNT(DISTINCT c.id) AS total_commandes,
        COALESCE(SUM(c.montant_total), 0) AS chiffre_affaires_total,
        COALESCE(SUM(CASE WHEN c.statut = 'EN_ATTENTE' THEN c.montant_total ELSE 0 END), 0) AS ca_en_attente,
        COALESCE(SUM(CASE WHEN c.statut = 'CONFIRMEE' THEN c.montant_total ELSE 0 END), 0) AS ca_confirme,
        COALESCE(SUM(CASE WHEN c.statut = 'LIVREE' THEN c.montant_total ELSE 0 END), 0) AS ca_livre
    FROM produit p
    LEFT JOIN ligne_commande lc ON p.id = lc.produit_id
    LEFT JOIN commande c ON lc.commande_id = c.id
    WHERE p.commercant_id = p_commercant_id;
END//
DELIMITER ;

-- ============================================
-- INDEX ADDITIONNELS POUR PERFORMANCE
-- ============================================

-- Index composites pour les requêtes fréquentes
CREATE INDEX idx_produit_commercant_actif ON produit(commercant_id, actif);
CREATE INDEX idx_commande_acheteur_statut ON commande(acheteur_id, statut);
CREATE INDEX idx_message_conversation_lu ON message(conversation_id, lu);
CREATE INDEX idx_paiement_commande_statut ON paiement(commande_id, statut);

-- ============================================
-- FIN DU SCHEMA
-- ============================================
