# 🎓 Référentiel des Clubs Étudiants

**Mini-projet 5** - Application de gestion des clubs étudiants et de leurs activités

## 📋 Description

Cette application permet aux étudiants de découvrir les clubs disponibles dans leur école, de s'y inscrire et de participer aux événements organisés. Les responsables de clubs peuvent créer et gérer leurs clubs ainsi que planifier des événements.

## 🛠️ Technologies Utilisées

### Backend
- **Laravel 11** - Framework PHP pour l'API REST
- **Laravel Sanctum** - Authentification par tokens
- **MySQL** - Base de données relationnelle
- **PHP 8.2+**

### Frontend
- **Vue.js 3** - Framework JavaScript progressif
- **Vue Router** - Gestion des routes
- **Axios** - Requêtes HTTP vers l'API
- **Vite** - Build tool moderne

## 📁 Structure du Projet

```
projet-inf/
├── backend/          # API Laravel
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/API/
│   │   │   └── Middleware/
│   │   └── Models/
│   ├── database/
│   │   └── migrations/
│   └── routes/
│       └── api.php
│
└── frontend/         # Application Vue.js
    ├── src/
    │   ├── components/
    │   ├── views/
    │   ├── router/
    │   └── services/
    └── public/
```

## ⚙️ Installation et Configuration

### Prérequis

- **PHP** >= 8.2
- **Composer**
- **Node.js** >= 18
- **MySQL** >= 8.0
- **Git**

### 1. Installation du Backend (Laravel)

```powershell
# Naviguer dans le dossier backend
cd backend

# Installer les dépendances PHP
composer install

# Copier le fichier d'environnement
copy .env.example .env

# Générer la clé d'application
php artisan key:generate

# Configurer la base de données dans .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=clubs_etudiants
# DB_USERNAME=root
# DB_PASSWORD=

# Créer la base de données
# Dans MySQL : CREATE DATABASE clubs_etudiants;

# Exécuter les migrations
php artisan migrate

# (Optionnel) Remplir la base avec des données de test
php artisan db:seed

# Démarrer le serveur Laravel
php artisan serve
```

Le backend sera accessible sur : **http://localhost:8000**

### 2. Installation du Frontend (Vue.js)

```powershell
# Naviguer dans le dossier frontend
cd frontend

# Installer les dépendances npm
npm install

# Démarrer le serveur de développement
npm run dev
```

Le frontend sera accessible sur : **http://localhost:5173**

## 🎯 Fonctionnalités Implémentées

### Authentification
- ✅ Inscription avec rôle (étudiant / responsable / admin)
- ✅ Connexion avec JWT (Laravel Sanctum)
- ✅ Déconnexion
- ✅ Protection des routes par authentification et rôle

### Gestion des Clubs
- ✅ Créer un club (responsables uniquement)
- ✅ Lister tous les clubs
- ✅ Filtrer les clubs par domaine
- ✅ Voir les détails d'un club
- ✅ Modifier/Supprimer un club (responsable créateur uniquement)
- ✅ Afficher les statistiques (membres, événements)

### Gestion des Événements
- ✅ Créer un événement pour un club (responsables uniquement)
- ✅ Lister tous les événements
- ✅ Filtrer les événements par date
- ✅ Voir les détails d'un événement
- ✅ Modifier/Supprimer un événement (responsable créateur uniquement)

### Inscriptions
- ✅ S'inscrire à un club (étudiants)
- ✅ Se désinscrire d'un club
- ✅ S'inscrire à un événement (étudiants)
- ✅ Se désinscrire d'un événement

### Tableaux de Bord
- ✅ Dashboard étudiant (mes clubs, mes événements à venir)
- ✅ Dashboard responsable (mes clubs, statistiques, création d'événements)

## 🔐 Rôles et Permissions

### Étudiant
- Voir les clubs et événements
- S'inscrire aux clubs et événements
- Accéder à son tableau de bord personnel

### Responsable
- Toutes les permissions étudiant
- Créer et gérer ses propres clubs
- Créer et gérer les événements de ses clubs
- Voir les statistiques de ses clubs

### Admin
- (À implémenter) : Gestion complète de tous les clubs et utilisateurs

## 📡 API Endpoints

### Authentification
```
POST   /api/register          - Inscription
POST   /api/login             - Connexion
POST   /api/logout            - Déconnexion (auth)
GET    /api/me                - Utilisateur connecté (auth)
```

### Clubs
```
GET    /api/clubs             - Liste des clubs (auth, filtrable par ?domaine=)
GET    /api/clubs/{id}        - Détails d'un club (auth)
GET    /api/clubs/{id}/stats  - Statistiques d'un club (auth)
POST   /api/clubs             - Créer un club (auth, responsable)
PUT    /api/clubs/{id}        - Modifier un club (auth, responsable, propriétaire)
DELETE /api/clubs/{id}        - Supprimer un club (auth, responsable, propriétaire)
```

### Événements
```
GET    /api/evenements        - Liste des événements (auth, filtrable par ?date= ou ?club_id=)
GET    /api/evenements/{id}   - Détails d'un événement (auth)
POST   /api/evenements        - Créer un événement (auth, responsable)
PUT    /api/evenements/{id}   - Modifier un événement (auth, responsable, propriétaire)
DELETE /api/evenements/{id}   - Supprimer un événement (auth, responsable, propriétaire)
```

### Inscriptions
```
POST   /api/clubs/{id}/inscription        - S'inscrire à un club (auth, étudiant)
DELETE /api/clubs/{id}/inscription        - Se désinscrire d'un club (auth, étudiant)
POST   /api/evenements/{id}/inscription   - S'inscrire à un événement (auth, étudiant)
DELETE /api/evenements/{id}/inscription   - Se désinscrire d'un événement (auth, étudiant)

GET    /api/mes-inscriptions-clubs        - Mes clubs inscrits (auth)
GET    /api/mes-inscriptions-evenements   - Mes événements inscrits (auth)
```

## 🗄️ Modèle de Données

### Users
- `id`, `name`, `email`, `password`, `role` (etudiant/responsable/admin)

### Clubs
- `id`, `nom`, `description`, `domaine`, `logo`, `reseaux`, `user_id` (responsable)

### Evenements
- `id`, `titre`, `description`, `date`, `lieu`, `club_id`

### InscriptionClubs
- `id`, `user_id`, `club_id`, `date_inscription`

### InscriptionEvenements
- `id`, `user_id`, `evenement_id`

## 🎨 Captures d'Écran Recommandées (pour la vidéo)

1. **Page d'accueil** - Landing page avec présentation
2. **Inscription/Connexion** - Formulaires d'authentification
3. **Liste des clubs** - Avec filtres par domaine
4. **Détail d'un club** - Avec statistiques et événements
5. **Dashboard étudiant** - Mes inscriptions
6. **Dashboard responsable** - Mes clubs et statistiques
7. **Création de club** - Formulaire complet
8. **Création d'événement** - Formulaire complet
9. **Liste des événements** - Avec filtres

## 🧪 Tests Manuels Recommandés

### Workflow Responsable
1. S'inscrire avec le rôle "responsable"
2. Créer un club (avec nom, domaine, description, logo)
3. Voir son club dans le dashboard responsable
4. Créer un événement pour ce club
5. Vérifier que les statistiques s'affichent

### Workflow Étudiant
1. S'inscrire avec le rôle "étudiant"
2. Parcourir les clubs disponibles
3. Filtrer les clubs par domaine
4. S'inscrire à un club
5. Voir les événements du club
6. S'inscrire à un événement
7. Vérifier le dashboard étudiant (clubs et événements inscrits)

### Tests de Sécurité
- ✅ Un étudiant ne peut pas créer de club
- ✅ Un étudiant ne peut pas créer d'événement
- ✅ Un responsable ne peut modifier que ses propres clubs
- ✅ Les routes protégées redirigent vers login si non authentifié
- ✅ Les inscriptions évitent les doublons

## 🐛 Dépannage

### Erreur CORS
Si vous rencontrez des erreurs CORS, vérifiez `backend/config/cors.php` :
```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_origins' => ['http://localhost:5173'],
'supports_credentials' => true,
```

### Erreur de connexion à la base de données
Vérifiez les credentials dans `backend/.env` et que MySQL est démarré.

### Token non reconnu
Vérifiez que l'intercepteur Axios est bien configuré dans `frontend/src/services/api.js`.

## 📦 Commandes Utiles

### Backend
```powershell
php artisan migrate:fresh        # Réinitialiser la base de données
php artisan route:list           # Lister toutes les routes API
php artisan tinker               # Console interactive PHP
```

### Frontend
```powershell
npm run build                    # Build de production
npm run lint                     # Vérifier le code
```

## 👨‍💻 Auteur

**Votre Nom** - Mini-projet 5 - Référentiel des Clubs Étudiants

## 📄 Licence

Ce projet est réalisé dans le cadre d'un projet académique.

---

**Bon développement ! 🚀**
