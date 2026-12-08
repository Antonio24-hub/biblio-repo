
-- =========================================
-- DONNEES DE TEST : GESTION DE BIBLIOTHEQUE
-- =========================================

PRAGMA foreign_keys = ON;

-- 1. ROLES
INSERT INTO role (nom) VALUES
('ADMINISTRATEUR'),
('GESTIONNAIRE'),
('UTILISATEUR');



-- 3. CATEGORIES
INSERT INTO categorie (nom) VALUES
('Roman'),
('Informatique'),
('Histoire'),
('Science');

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

