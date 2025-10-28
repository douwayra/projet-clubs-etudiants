-- =========================================
-- Script de Données de Test
-- Référentiel des Clubs Étudiants
-- =========================================

-- IMPORTANT : Exécuter ce script APRÈS avoir fait "php artisan migrate"

-- =========================================
-- 1. UTILISATEURS DE TEST
-- =========================================

-- Mot de passe pour tous : "password"
-- Hash bcrypt de "password" : $2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi

-- Responsables de clubs
INSERT INTO users (name, email, email_verified_at, password, role, created_at, updated_at) VALUES
('Alice Responsable', 'alice@test.com', NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'responsable', NOW(), NOW()),
('Bob Manager', 'bob@test.com', NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'responsable', NOW(), NOW()),
('Claire Chef', 'claire@test.com', NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'responsable', NOW(), NOW());

-- Étudiants
INSERT INTO users (name, email, email_verified_at, password, role, created_at, updated_at) VALUES
('David Étudiant', 'david@test.com', NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant', NOW(), NOW()),
('Emma Martin', 'emma@test.com', NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant', NOW(), NOW()),
('François Dupont', 'francois@test.com', NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant', NOW(), NOW());

-- =========================================
-- 2. CLUBS
-- =========================================

INSERT INTO clubs (nom, description, domaine, logo, reseaux, user_id, created_at, updated_at) VALUES
('Club Informatique', 'Passionnés de technologie et de programmation. Nous organisons des hackathons, ateliers et conférences tech.', 'Technologie', 'https://cdn-icons-png.flaticon.com/512/2920/2920277.png', '@club_informatique', 1, NOW(), NOW()),

('Club Théâtre', 'Troupe de théâtre étudiante. Nous montons des pièces classiques et contemporaines tout au long de l''année.', 'Artistique', 'https://cdn-icons-png.flaticon.com/512/3050/3050158.png', '@theatre_campus', 2, NOW(), NOW()),

('Club Football', 'Équipe de football universitaire. Entraînements hebdomadaires et tournois inter-écoles.', 'Sport', 'https://cdn-icons-png.flaticon.com/512/53/53283.png', '@campus_fc', 3, NOW(), NOW()),

('Club Échecs', 'Club d''échecs pour tous niveaux. Tournois mensuels et cours pour débutants.', 'Scientifique', 'https://cdn-icons-png.flaticon.com/512/854/854929.png', '@echecs_campus', 1, NOW(), NOW()),

('Club Photo', 'Amateurs et passionnés de photographie. Sorties photo, expositions et concours.', 'Artistique', 'https://cdn-icons-png.flaticon.com/512/3342/3342137.png', '@photo_club', 2, NOW(), NOW()),

('Club Débat', 'Club de débats et éloquence. Préparation aux concours d''éloquence nationaux.', 'Culture', 'https://cdn-icons-png.flaticon.com/512/3976/3976625.png', '@debat_campus', 3, NOW(), NOW());

-- =========================================
-- 3. ÉVÉNEMENTS
-- =========================================

-- Événements à venir
INSERT INTO evenements (titre, description, date, lieu, club_id, created_at, updated_at) VALUES
('Hackathon 2025', 'Hackathon de 24h sur le thème de l''IA et du développement durable. Prix pour les 3 meilleures équipes !', '2025-11-15 09:00:00', 'Salle Informatique A101', 1, NOW(), NOW()),

('Pièce : Le Malade Imaginaire', 'Représentation de la célèbre pièce de Molière par notre troupe de théâtre.', '2025-11-20 19:30:00', 'Amphithéâtre Principal', 2, NOW(), NOW()),

('Match Inter-Écoles', 'Match amical contre l''École de Commerce de Lyon. Venez nombreux nous encourager !', '2025-11-10 15:00:00', 'Stade Municipal', 3, NOW(), NOW()),

('Tournoi d''Échecs', 'Tournoi mensuel ouvert à tous. Inscription sur place.', '2025-11-12 14:00:00', 'Salle B205', 4, NOW(), NOW()),

('Sortie Photo - Automne', 'Balade photographique dans le parc pour capturer les couleurs de l''automne.', '2025-11-08 10:00:00', 'Parc de la Tête d''Or', 5, NOW(), NOW()),

('Concours d''Éloquence', 'Sélection interne pour le concours national. Thème : "L''innovation au service de l''humanité"', '2025-11-18 18:00:00', 'Salle des Conférences', 6, NOW(), NOW());

-- Événements passés (pour les statistiques)
INSERT INTO evenements (titre, description, date, lieu, club_id, created_at, updated_at) VALUES
('Atelier Python pour Débutants', 'Introduction au langage Python et à la programmation orientée objet.', '2025-10-15 14:00:00', 'Lab Info 3', 1, NOW(), NOW()),

('Improvisation Théâtrale', 'Soirée impro avec des exercices et matchs d''improvisation.', '2025-10-20 20:00:00', 'Salle Polyvalente', 2, NOW(), NOW()),

('Entraînement Intensif', 'Préparation physique et tactique pour le championnat.', '2025-10-22 17:00:00', 'Stade Municipal', 3, NOW(), NOW());

-- =========================================
-- 4. INSCRIPTIONS AUX CLUBS
-- =========================================

INSERT INTO inscription_clubs (user_id, club_id, date_inscription, created_at, updated_at) VALUES
-- David est inscrit à 3 clubs
(4, 1, '2025-10-01 10:00:00', NOW(), NOW()),  -- Club Informatique
(4, 4, '2025-10-05 11:00:00', NOW(), NOW()),  -- Club Échecs
(4, 6, '2025-10-10 09:00:00', NOW(), NOW()),  -- Club Débat

-- Emma est inscrite à 2 clubs
(5, 2, '2025-10-02 14:00:00', NOW(), NOW()),  -- Club Théâtre
(5, 5, '2025-10-08 16:00:00', NOW(), NOW()),  -- Club Photo

-- François est inscrit à 2 clubs
(6, 3, '2025-10-03 15:00:00', NOW(), NOW()),  -- Club Football
(6, 1, '2025-10-07 13:00:00', NOW(), NOW());  -- Club Informatique

-- =========================================
-- 5. INSCRIPTIONS AUX ÉVÉNEMENTS
-- =========================================

INSERT INTO inscription_evenements (user_id, evenement_id, created_at, updated_at) VALUES
-- David inscrit aux événements tech et débat
(4, 1, NOW(), NOW()),  -- Hackathon
(4, 4, NOW(), NOW()),  -- Tournoi Échecs
(4, 6, NOW(), NOW()),  -- Concours Éloquence

-- Emma inscrite aux événements artistiques
(5, 2, NOW(), NOW()),  -- Pièce de théâtre
(5, 5, NOW(), NOW()),  -- Sortie Photo

-- François inscrit au sport et tech
(6, 3, NOW(), NOW()),  -- Match Inter-Écoles
(6, 1, NOW(), NOW());  -- Hackathon

-- =========================================
-- RÉSUMÉ DES COMPTES DE TEST
-- =========================================

-- RESPONSABLES (peuvent créer clubs et événements) :
--   alice@test.com     / password  → Clubs : Informatique, Échecs
--   bob@test.com       / password  → Clubs : Théâtre, Photo
--   claire@test.com    / password  → Clubs : Football, Débat

-- ÉTUDIANTS (peuvent s'inscrire aux clubs et événements) :
--   david@test.com     / password
--   emma@test.com      / password
--   francois@test.com  / password

-- =========================================
-- VÉRIFICATIONS
-- =========================================

-- Compter les utilisateurs
SELECT role, COUNT(*) as total FROM users GROUP BY role;

-- Compter les clubs par domaine
SELECT domaine, COUNT(*) as total FROM clubs GROUP BY domaine;

-- Compter les événements (passés vs à venir)
SELECT 
    CASE WHEN date < NOW() THEN 'Passés' ELSE 'À venir' END as statut,
    COUNT(*) as total 
FROM evenements 
GROUP BY statut;

-- Compter les inscriptions
SELECT 
    'Inscriptions Clubs' as type, COUNT(*) as total FROM inscription_clubs
UNION ALL
SELECT 
    'Inscriptions Événements' as type, COUNT(*) as total FROM inscription_evenements;
