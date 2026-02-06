# Blog Symfony

Projet de blog développé avec Symfony 7.4 dans le cadre de l'examen de fin de module.

## Fonctionnalités

- Authentification et gestion des utilisateurs
- Gestion des rôles (Admin, User, Visiteur)
- CRUD complet des articles
- Système de commentaires avec modération
- Interface responsive avec Bootstrap
- Catégorisation des articles

## Installation

1. Cloner le projet
\`\`\`bash
git clone https://github.com/votre-username/blog-symfony.git
cd blog-symfony
\`\`\`

2. Installer les dépendances
\`\`\`bash
composer install
npm install
\`\`\`

3. Configurer la base de données
\`\`\`bash
# Modifier .env avec vos paramètres
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
\`\`\`

4. Lancer le serveur
\`\`\`bash
symfony serve
npm run dev
\`\`\`

## Comptes de test

- **Admin**: admin@blog.com / admin123
- **User**: user@blog.com / user123

## Technologies

- Symfony 7.4
- PHP 8.2+
- MySQL
- Bootstrap 5.3
- Doctrine ORM

## Auteur

Votre Nom - Examen Fin de Module PHP Symfony
\`\`\`

---

## 9. Navigation et Accès aux Pages

### 9.1 Démarrage du Serveur

Après avoir tout configuré, voici comment accéder à votre application :
```bash
# Démarrer le serveur Symfony
symfony serve

# Ou avec PHP built-in server
php -S localhost:8000 -t public/

# Le serveur indiquera l'URL, généralement :
# http://127.0.0.1:8000
```

### 9.2 Plan de Navigation Complet

#### **PAGES PUBLIQUES (Accessibles à tous - visiteurs non connectés)**

| Page | URL | Description |
|------|-----|-------------|
| 🏠 **Accueil** | `http://127.0.0.1:8000/` | Page d'accueil avec les articles récents |
| 📰 **Liste des articles** | `http://127.0.0.1:8000/posts` | Tous les articles du blog |
| 📄 **Détail d'un article** | `http://127.0.0.1:8000/post/{id}` | Article complet avec commentaires (ex: /post/1) |
| 🏷️ **Articles par catégorie** | `http://127.0.0.1:8000/category/{id}` | Articles d'une catégorie spécifique |
| 🔐 **Connexion** | `http://127.0.0.1:8000/login` | Formulaire de connexion |
| ✍️ **Inscription** | `http://127.0.0.1:8000/register` | Formulaire d'inscription |

#### **PAGES UTILISATEURS (Connecté requis - ROLE_USER)**

| Page | URL | Description |
|------|-----|-------------|
| 💬 **Ajouter un commentaire** | Sur la page de l'article | Formulaire visible seulement si connecté |
| 👤 **Profil** | `http://127.0.0.1:8000/profile` | Voir/modifier son profil (facultatif) |

#### **PAGES ADMIN (Admin uniquement - ROLE_ADMIN)**

| Page | URL | Description |
|------|-----|-------------|
| 🎛️ **Tableau de bord** | `http://127.0.0.1:8000/admin/` | Dashboard administrateur |
| ➕ **Nouvel article** | `http://127.0.0.1:8000/admin/post/new` | Créer un article |
| ✏️ **Modifier article** | `http://127.0.0.1:8000/admin/post/{id}/edit` | Modifier un article existant |
| 🗑️ **Supprimer article** | `http://127.0.0.1:8000/admin/post/{id}/delete` | Supprimer un article (POST) |
| 👥 **Gestion utilisateurs** | `http://127.0.0.1:8000/admin/users` | Liste et gestion des utilisateurs |
| ✅ **Activer/Désactiver user** | `http://127.0.0.1:8000/admin/user/{id}/toggle-active` | Valider ou bloquer un compte |
| ✔️ **Approuver commentaire** | `http://127.0.0.1:8000/admin/comment/{id}/approve` | Valider un commentaire |
| ❌ **Rejeter commentaire** | `http://127.0.0.1:8000/admin/comment/{id}/reject` | Rejeter un commentaire |
| 📁 **Nouvelle catégorie** | `http://127.0.0.1:8000/admin/category/new` | Créer une catégorie |
