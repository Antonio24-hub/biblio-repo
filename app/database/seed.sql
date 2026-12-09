
-- =========================================
-- DONNEES DE TEST : GESTION DE BIBLIOTHEQUE
-- =========================================

PRAGMA foreign_keys = ON;

-- 1. ROLES
INSERT INTO role (nom) VALUES
('ADMINISTRATEUR'),
('GESTIONNAIRE'),
('UTILISATEUR'),
('VISITEUR');

-- 2. Comptes administrateur et gestionnaire
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role) VALUES
('Administrateur', 'Principal', 'admin@gmail.com', '$2y$10$eqoYgzehV8KTTUEOGIDjb.RRR828pjL42/pylSXgnEnf..Xqjr7Lm', (SELECT id FROM role WHERE nom = 'ADMINISTRATEUR')),
('Gestionnaire', 'Principal', 'gestionnaire@gmail.com', '$2y$10$7/DysCuRGwykBg.DRMEZHOqwNOq/OBzyz.E09INI9vRC9B0GR7JuO', (SELECT id FROM role WHERE nom = 'GESTIONNAIRE'));

INSERT INTO client (id_utilisateur, nom, prenom, email)
SELECT id, nom, prenom, email FROM utilisateur
WHERE email IN ('admin@gmail.com', 'gestionnaire@gmail.com');

-- 3. CATEGORIES
INSERT INTO categorie (nom) VALUES
('Roman'),
('Informatique'),
('Histoire'),
('Science');

-- 3b. PRODUITS ET CATEGORIES DU MODULE NIVEAU 2
INSERT INTO category (name) VALUES
('Roman'),
('Informatique'),
('Histoire'),
('Science');

INSERT INTO product (name, description, price, stock, category_id) VALUES
('Les Misérables', 'Roman historique de Victor Hugo', 25.50, 5, (SELECT id FROM category WHERE name = 'Roman')),
('Clean Code', 'Guide de programmation professionnelle', 39.90, 8, (SELECT id FROM category WHERE name = 'Informatique')),
('Histoire de Madagascar', 'Ouvrage sur l’histoire malgache', 18.00, 3, (SELECT id FROM category WHERE name = 'Histoire')),
('Une brève histoire du temps', 'Introduction populaire à la cosmologie', 22.00, 6, (SELECT id FROM category WHERE name = 'Science'));

-- 4. LIVRES
INSERT INTO livre (
    titre, isbn, annee_publication,
    quantite_totale, quantite_disponible, id_categorie
) VALUES
('Les Misérables', '9782253096344', 1862, 5, 3, 1),
('L Etranger', '9782070360024', 1942, 3, 2, 1),
('Clean Code', '9780132350884', 2008, 4, 4, 2),
('Introduction aux algorithmes', '9782100545261', 2009, 2, 1, 2),
('Histoire de Madagascar', '9782708700000', 2010, 3, 3, 3),
('Une brève histoire du temps', '9780553380163', 1988, 2, 2, 4);

-- 5. AUTEURS
INSERT INTO auteur (nom, prenom) VALUES
('Hugo', 'Victor'),
('Camus', 'Albert'),
('Martin', 'Robert C.'),
('Cormen', 'Thomas H.'),
('Raharijaona', 'Michel'),
('Hawking', 'Stephen');

-- 6. ASSOCIATION LIVRES - AUTEURS
INSERT INTO livre_auteur (id_livre, id_auteur) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6);


-- 8. STATUTS
INSERT INTO statut (libelle, description) VALUES
('EN_ATTENTE', 'La reservation attend une decision'),
('VALIDEE', 'La reservation a ete acceptee'),
('ANNULEE', 'La reservation a ete annulee'),
('TERMINEE', 'La reservation est cloturee');

INSERT OR IGNORE INTO regle (cle, valeur) VALUES
('duree_emprunt_jours', '14'),
('limite_emprunts_utilisateur', '3'),
('reservation_active_jours', '7');

