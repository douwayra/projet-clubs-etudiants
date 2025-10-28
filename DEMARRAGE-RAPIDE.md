# 🚀 Guide de Démarrage Rapide

## ⚡ Installation Express (5 minutes)

### 1️⃣ Backend (Terminal 1)

```powershell
cd backend
composer install
copy .env.example .env
php artisan key:generate
```

**Configurer `.env` :**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clubs_etudiants
DB_USERNAME=root
DB_PASSWORD=
```

**Créer la base de données dans MySQL :**
```sql
CREATE DATABASE clubs_etudiants;
```

**Migrer et démarrer :**
```powershell
php artisan migrate
php artisan serve
```

✅ Backend accessible sur : **http://localhost:8000**

---

### 2️⃣ Frontend (Terminal 2)

```powershell
cd frontend
npm install
npm run dev
```

✅ Frontend accessible sur : **http://localhost:5173**

---

## 🎬 Test Rapide (Scénario Complet)

### Créer un Responsable de Club

1. Ouvrir **http://localhost:5173**
2. Cliquer sur **Inscription**
3. Remplir :
   - Nom : `Jean Dupont`
   - Email : `jean@example.com`
   - Mot de passe : `password`
   - Rôle : **Responsable**
4. Cliquer **S'inscrire**

### Créer un Club

1. Vous êtes redirigé vers le **Dashboard Responsable**
2. Cliquer **➕ Créer un nouveau club**
3. Remplir :
   - Nom : `Club Informatique`
   - Description : `Passionnés de tech et de code`
   - Domaine : **Technologie**
   - Logo : `https://example.com/logo.png` (optionnel)
   - Réseaux : `@club_info` (optionnel)
4. Cliquer **Créer**

### Créer un Événement

1. Dans le dashboard, cliquer **Créer événement** sur votre club
2. Remplir :
   - Titre : `Hackathon 2025`
   - Description : `24h de code non-stop !`
   - Date : Choisir une date future
   - Lieu : `Salle A101`
3. Cliquer **Créer l'événement**

### Tester en tant qu'Étudiant

1. **Se déconnecter** (bouton en haut à droite)
2. Cliquer **Inscription**
3. Créer un compte étudiant :
   - Nom : `Marie Martin`
   - Email : `marie@example.com`
   - Mot de passe : `password`
   - Rôle : **Étudiant**
4. Naviguer vers **Clubs**
5. Filtrer par **Technologie**
6. Cliquer sur **Club Informatique** → **S'inscrire à ce club**
7. Cliquer sur l'événement **Hackathon 2025** → **S'inscrire à cet événement**
8. Aller dans **Mon Espace** → Voir vos inscriptions

---

## 🎥 Checklist pour la Vidéo de Démonstration

### Introduction (30 sec)
- ✅ Présenter le projet
- ✅ Montrer la page d'accueil

### Partie Responsable (1 min 30)
- ✅ Inscription en tant que responsable
- ✅ Création d'un club avec tous les champs
- ✅ Dashboard responsable avec statistiques
- ✅ Création d'un événement
- ✅ Voir les statistiques du club (membres, événements)

### Partie Étudiant (1 min 30)
- ✅ Inscription en tant qu'étudiant
- ✅ Navigation et filtres par domaine
- ✅ Consultation détail d'un club
- ✅ Inscription à un club
- ✅ Inscription à un événement
- ✅ Dashboard étudiant (mes clubs + événements)

### Fonctionnalités Techniques (1 min)
- ✅ Montrer les routes protégées (tentative d'accès sans connexion)
- ✅ Déconnexion et reconnexion
- ✅ Filtres et recherches
- ✅ Responsive design (réduire fenêtre)

### Conclusion (30 sec)
- ✅ Récapitulatif des fonctionnalités
- ✅ Technologies utilisées

---

## ✅ Vérifications Avant la Vidéo

### Backend
```powershell
cd backend
php artisan route:list  # Vérifier que toutes les routes existent
```

### Frontend
- ✅ Toutes les pages se chargent sans erreur console
- ✅ Les images de logo s'affichent (ou prévoir des placeholders)
- ✅ Les filtres fonctionnent
- ✅ Les inscriptions fonctionnent sans doublon

### Base de Données
- ✅ Au moins 3-4 clubs de domaines différents
- ✅ Au moins 5-6 événements (passés et à venir)
- ✅ Au moins 2 utilisateurs (1 responsable, 1 étudiant)

---

## 🎯 Comptes de Test Recommandés

### Responsable
- Email : `responsable@test.com`
- Password : `password`

### Étudiant
- Email : `etudiant@test.com`
- Password : `password`

---

## 📊 Données de Test SQL (Optionnel)

Si vous voulez ajouter rapidement des données de test :

```sql
-- Insérer un responsable
INSERT INTO users (name, email, password, role, created_at, updated_at) 
VALUES ('Alice Responsable', 'alice@test.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'responsable', NOW(), NOW());

-- Insérer un étudiant
INSERT INTO users (name, email, password, role, created_at, updated_at) 
VALUES ('Bob Étudiant', 'bob@test.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant', NOW(), NOW());

-- Mot de passe pour les deux : "password"
```

---

## 🐛 Problèmes Courants

### "Connection refused" sur l'API
👉 Vérifier que `php artisan serve` tourne sur le port 8000

### "CORS error"
👉 Vérifier `backend/config/cors.php` → `allowed_origins` contient `http://localhost:5173`

### "Unauthenticated" sur toutes les requêtes
👉 Vérifier que le token est bien stocké dans `localStorage`
👉 Console navigateur → Application → Local Storage

### Les filtres ne fonctionnent pas
👉 Vérifier la console navigateur pour les erreurs JavaScript

---

## 📞 Support

En cas de problème, vérifier :
1. Console navigateur (F12)
2. Logs Laravel : `backend/storage/logs/laravel.log`
3. Terminal backend et frontend pour les erreurs

---

**Bon tournage de vidéo ! 🎬**
