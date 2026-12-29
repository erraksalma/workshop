
USE espace_membre;

-- 1. Membres et formation
SELECT m.nom, m.prenom, f.nom AS formation
FROM membres m JOIN formations f ON f.id = m.formation_id
ORDER BY m.nom;

-- 2. Nombre de membres par formation
SELECT f.nom, COUNT(m.id) AS membres
FROM formations f LEFT JOIN membres m ON m.formation_id = f.id
GROUP BY f.id, f.nom;

-- 3. Jamais connectés
SELECT m.prenom, m.nom
FROM membres m LEFT JOIN connexions c ON c.membre_id = m.id
WHERE c.id IS NULL;

-- 4. Dernière connexion de chaque membre
SELECT m.prenom, MAX(c.date_connexion) AS derniere
FROM membres m LEFT JOIN connexions c ON c.membre_id = m.id
GROUP BY m.id, m.prenom
ORDER BY derniere DESC;

-- 5. Toutes les connexions
SELECT c.date_connexion, m.prenom, m.nom, f.nom AS formation
FROM connexions c
JOIN membres m ON m.id = c.membre_id
JOIN formations f ON f.id = m.formation_id
ORDER BY c.date_connexion DESC;
