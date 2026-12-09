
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

-- 2. UTILISATEURS DE TEST
-- mots de passe : visiteur123, utilisateur123, gestionnaire123, admin123
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role) VALUES
('Visiteur', 'Test', 'visiteur@biblio.test', '$2y$10$EZ1/WlM.uXm5EseE/yrpeOl362BvloyhnGL5nPvmM1sTZj5aXfwCG', (SELECT id FROM role WHERE nom = 'VISITEUR')),
('Utilisateur', 'Test', 'utilisateur@biblio.test', '$2y$10$ngBG28NBcos0nUNLSbbdO.8/xvkdrkthIW918RP750n6fuGjxc/om', (SELECT id FROM role WHERE nom = 'UTILISATEUR')),
('Gestionnaire', 'Test', 'gestionnaire@biblio.test', '$2y$10$U05Efw00GHmxoy94Jya6SObUSdpPzegGo/IxLP6TW4cV4fmATmeQC', (SELECT id FROM role WHERE nom = 'GESTIONNAIRE')),
('Admin', 'Test', 'admin@biblio.test', '$2y$10$02NeF21CyiK8ucVDsBQVBuvyB6jzNbIeSxHEnnSxfmJd8DFUXx8ha', (SELECT id FROM role WHERE nom = 'ADMINISTRATEUR'));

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

