PROJET PHP PUR - GESTION DE PRODUITS
======================================

AUTEUR
------
[Votre Nom / Assistant IA]

DESCRIPTION
-----------
Ce projet est une application web développée en PHP pur (sans framework), HTML et CSS.
Elle permet la gestion d'utilisateurs (inscription, connexion) et la gestion de produits (CRUD).

PRÉREQUIS
---------
- Serveur Web (Apache/Nginx) avec PHP 7.4+ (ex: XAMPP, WAMP, MAMP)
- Base de données MySQL

INSTALLATION
------------
1. Copiez tous les fichiers dans le répertoire racine de votre serveur web (ex: `htdocs` ou `www`).
2. Créez une base de données nommée `php_app_db` dans votre gestionnaire MySQL (ex: phpMyAdmin).
3. Importez le fichier `database.sql` situé à la racine du projet pour créer les tables nécessaires.
4. Configurez la connexion à la base de données dans le fichier `config/db.php` si vos identifiants diffèrent de ceux par défaut (root / sans mot de passe).

UTILISATION
-----------
1. Accédez à la page d'accueil via votre navigateur (ex: `http://localhost/test/index.php`).
2. Créez un compte via le bouton "Inscription".
3. Connectez-vous avec vos identifiants.
4. Accédez à la section "Produits" pour ajouter, modifier ou supprimer des articles.

STRUCTURE DU PROJET
-------------------
/config         -> Configuration de la base de données
/public/css     -> Feuilles de style CSS
/auth           -> Scripts d'authentification (login, register, logout)
/crud           -> Scripts de gestion des produits (create, read, update, delete)
/templates      -> (Optionnel) Fichiers de template réutilisables
index.php       -> Page d'accueil
database.sql    -> Script de création de la base de données

FONCTIONNALITÉS
---------------
- Authentification sécurisée (mots de passe hachés)
- Protection des pages (redirection si non connecté)
- CRUD complet sur la table 'products'
- Interface responsive et moderne
- Gestion des erreurs de formulaire
