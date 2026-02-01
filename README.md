# Boutique Virtuelle BF

Plateforme e-commerce pour connecter les commerçants et acheteurs au Burkina Faso.

## 📋 Prérequis

- PHP 8.0 ou supérieur
- MySQL 8.0 ou supérieur
- WAMP Server (ou XAMPP/LAMP)
- Navigateur web moderne

## 🚀 Installation

### 1. Cloner ou télécharger le projet

Placez le dossier `boutique-virtuelle` dans le répertoire `www` de WAMP (généralement `C:\wamp64\www\`).

### 2. Créer la base de données

1. Démarrez WAMP
2. Accédez à phpMyAdmin (http://localhost/phpmyadmin)
3. Importez le fichier `sql/schema.sql` pour créer la base de données et les tables

Ou exécutez manuellement :
```bash
mysql -u root -p < sql/schema.sql
```

### 3. Configuration

Le fichier `config/config.php` contient déjà les paramètres par défaut pour WAMP :
- Host: localhost
- Database: boutique_virtuelle
- User: root
- Password: (vide)

Modifiez ces paramètres si nécessaire.

### 4. Permissions

Assurez-vous que les dossiers suivants sont accessibles en écriture :
- `public/uploads/`
- `logs/` (sera créé automatiquement)

### 5. URL Rewriting

Le fichier `.htaccess` est déjà configuré. Assurez-vous que le module `mod_rewrite` est activé dans Apache.

## 🌐 Accès à l'application

Une fois l'installation terminée, lancez le serveur de développement :

**Avec le serveur PHP intégré (Recommandé pour le développement) :**
```bash
php -S localhost:8000 -t public public/router.php
```

**Ou avec WAMP/XAMPP :**
```
http://localhost/boutique-virtuelle/public
```

Accédez ensuite à : **`http://localhost:8000`**

## 👥 Comptes de test

Le fichier SQL contient des utilisateurs de test (mot de passe à générer) :

**Acheteur :**
- Email: moussa@acheteur.bf
- Mot de passe: password123

**Commerçants :**
- Email: aminata@commercant.bf
- Mot de passe: password123

- Email: ibrahim@commercant.bf
- Mot de passe: password123

> **Note:** Les mots de passe dans le SQL sont des exemples. Vous devrez les régénérer avec bcrypt.

## 📁 Structure du projet

```
boutique-virtuelle/
├── public/              # Point d'entrée et assets publics
│   ├── index.php       # Point d'entrée unique
│   ├── .htaccess       # Configuration Apache
│   ├── assets/         # CSS, JS, images
│   └── uploads/        # Images uploadées
├── app/
│   ├── controllers/    # Contrôleurs MVC
│   ├── models/         # Modèles MVC
│   ├── views/          # Vues (templates)
│   └── core/           # Classes core (Database, Router, etc.)
├── config/
│   └── config.php      # Configuration de l'application
└── sql/
    └── schema.sql      # Schéma de base de données
```

## 🔒 Sécurité

- Hashage des mots de passe avec bcrypt (cost 12)
- Protection CSRF sur tous les formulaires
- Requêtes préparées pour toutes les interactions BDD
- Validation et assainissement des entrées
- Sessions sécurisées (httponly, secure)
- Protection contre les tentatives de connexion multiples

## 🎨 Fonctionnalités

### Pour les acheteurs
- ✅ Inscription et connexion
- ✅ Parcourir le catalogue de produits
- ✅ Recherche et filtres
- ✅ Panier d'achat
- ✅ Passer des commandes
- ✅ Paiement (Orange Money, Moov Money, Livraison)
- ✅ Suivi des commandes
- ✅ Messagerie avec les commerçants

### Pour les commerçants
- ✅ Inscription et connexion
- ✅ Gestion des produits (CRUD)
- ✅ Gestion des stocks
- ✅ Gestion des commandes
- ✅ Système d'abonnement
- ✅ Statistiques et tableau de bord
- ✅ Messagerie avec les acheteurs

## 🛠️ Technologies utilisées

- **Backend:** PHP 8.x (POO, MVC)
- **Base de données:** MySQL 8.0
- **Frontend:** HTML5, CSS3 (Vanilla), JavaScript (Vanilla)
- **Fonts:** Google Fonts (Inter)
- **Serveur:** Apache (WAMP)

## 📝 Développement

### Ajouter un nouveau contrôleur

1. Créer le fichier dans `app/controllers/`
2. Étendre la classe `Controller`
3. L'URL sera automatiquement routée

Exemple :
```php
<?php
class MonController extends Controller {
    public function index() {
        $this->view('mon_controller/index');
    }
}
```

### Ajouter un nouveau modèle

1. Créer le fichier dans `app/models/`
2. Étendre la classe `Model`
3. Définir la propriété `$table`

## 🐛 Débogage

En mode développement (`APP_ENV = 'development'` dans config.php) :
- Les erreurs PHP sont affichées
- Les erreurs SQL sont loggées dans `logs/database_errors.log`
- Les erreurs de modèle dans `logs/model_errors.log`

## 📄 Licence

Projet académique - Burkina Faso 2026

## 👨‍💻 Auteur

Développé pour le projet de plateforme e-commerce au Burkina Faso

## 🆘 Support

Pour toute question ou problème :
- Vérifiez que WAMP est démarré
- Vérifiez que la base de données est créée
- Consultez les logs dans le dossier `logs/`
- Vérifiez que `mod_rewrite` est activé dans Apache
