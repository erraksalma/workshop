USE espace_membre;

SET @hash = '$2y$12$iQ3mMOZC9xqYNlopOWJRx.59DMucUMKPB3DYc0Gqh3c2BlIokZPeK';

INSERT INTO formations (nom) VALUES
('Développement web'),
('Design graphique'),
('Data'),
('Cybersécurité');

INSERT INTO membres (nom, prenom, email, mot_de_passe, formation_id) VALUES
('Martin', 'Léa', 'lea.martin@example.com', @hash, 1),
('Bernard', 'Hugo', 'hugo.bernard@example.com', @hash, 1),
('Laurent', 'Emma', 'emma.laurent@example.com', @hash, 2),
('Moreau', 'Lucas', 'lucas.moreau@example.com', @hash, 1),
('Petit', 'Chloé', 'chloe.petit@example.com', @hash, 3),
('Roux', 'Nathan', 'nathan.roux@example.com', @hash, 2);

INSERT INTO connexions (membre_id, date_connexion) VALUES
(1, '2026-12-21 09:05:00'),
(1, '2026-12-22 09:10:00'),
(1, '2026-12-24 14:30:00'),
(2, '2026-12-21 09:12:00'),
(2, '2026-12-23 10:00:00'),
(3, '2026-12-22 08:55:00'),
(5, '2026-12-23 16:20:00'),
(5, '2026-12-24 09:00:00');