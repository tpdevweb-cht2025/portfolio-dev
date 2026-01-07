# Portfolio Dev - Projet MySQL & PHP

Projet de base de données pour la gestion de portfolios de développeurs avec leurs projets, clients, technologies et compétences.

## 📋 Prérequis

- PHP 8.1 ou supérieur
- MySQL 8.0 ou supérieur
- PDO extension activée
- Accès terminal/ligne de commande

## 🗄️ Structure de la base de données

La base de données `portfoliodev` contient les tables suivantes :

### Tables principales

- **projects** : Projets réalisés avec titre, description, dates et URL
- **employees** : Développeurs avec nom, bio, email et localisation
- **customers** : Clients (TPE/PME, Startups, Associations, etc.)
- **cities** : Communes du Grand Est, Lorraine et Bourgogne
- **stacks** : Technologies web (React, Laravel, Node.js, PHP, etc.) avec versions
- **statuses** : Métiers du numérique (Développeur Full Stack, DevOps, UX/UI Designer, etc.)
- **images** : Images des projets

### Tables de liaison

- **projects_stacks** : Technologies utilisées par projet
- **images_projects** : Images associées aux projets
- **employees_projects_statuses** : Développeurs assignés aux projets avec leurs rôles et statut de responsable

## 🚀 Installation

### 1. Configurer les paramètres de connexion

Ouvrez le fichier `migrations/seed.php` et modifiez les paramètres de connexion :

```php
$host = 'localhost';
$dbname = 'portfoliodev';
$username = 'root';        // Votre utilisateur MySQL
$password = '';            // Votre mot de passe MySQL
```

Le script va insérer :

- 35 villes du Grand Est et de Bourgogne
- 25 métiers du développement web
- 59 stacks technologiques (avec plusieurs versions de React, Laravel, PHP, Next.js, etc.)
- 97 clients
- 189 développeurs
- 89 projets
- 165 images
- Toutes les liaisons nécessaires

### 2. Lancer la création la base de données (schema + données)

Il suffit d'exécuter le script de création et de seeding :

```bash
php migrations/seed.php
```

## 📊 Données générées

### Caractéristiques des données

- **Communes** : Strasbourg, Nancy, Metz, Reims, Dijon, Mulhouse, Colmar, etc.
- **Technologies** : 59 stacks avec versions multiples (React 19.2, Laravel 12.0, PHP 8.4, etc.)
- **Métiers** : Développeur Full Stack, Frontend, Backend, DevOps, Tech Lead, UX/UI Designer, etc.
- **Types de clients** : TPE/PME, Startups, ETI, Grand compte, Associations, Collectivités, etc.

### Règles de gestion

- Chaque projet a entre 3 et 8 stacks technologiques
- Chaque projet a entre 1 et 4 images
- Chaque projet a entre 2 et 11 développeurs
- **Responsables** :
  - 1 responsable si 1 à 6 développeurs sur le projet
  - 2 responsables si 7 à 11 développeurs sur le projet

## 📝 Notes

- Les emails, téléphones et URLs sont générés aléatoirement
- Les contraintes d'unicité sont gérées (emails, URLs, etc.)
- Les dates de projets sont comprises entre 2020 et 2024
- Les versions des stacks sont basées sur les releases officielles

## 🛠️ Dépannage

### Erreur de connexion PDO

Vérifiez que :

- MySQL est démarré
- Les identifiants sont corrects
- La base de données existe

---

Créé pour l'apprentissage du développement web et de MySQL.
