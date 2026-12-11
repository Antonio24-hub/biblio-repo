
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    id_role INTEGER NOT NULL,
    FOREIGN KEY (id_role) REFERENCES role(id)
);

CREATE TABLE IF NOT EXISTS client (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL UNIQUE,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    date_inscription TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS category (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS product (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL DEFAULT 0,
    stock INTEGER NOT NULL DEFAULT 0,
    category_id INTEGER NOT NULL,
    image TEXT,
    FOREIGN KEY (category_id) REFERENCES category(id) ON UPDATE CASCADE,
    CHECK (price >= 0),
    CHECK (stock >= 0)
);

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS livre (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    isbn TEXT UNIQUE,
    annee_publication INTEGER,
    quantite_totale INTEGER NOT NULL DEFAULT 1,
    quantite_disponible INTEGER NOT NULL DEFAULT 1,
    id_categorie INTEGER NOT NULL,

    FOREIGN KEY (id_categorie) REFERENCES categorie(id),

    CHECK (annee_publication IS NULL OR annee_publication > 0),
    CHECK (quantite_totale > 0),
    CHECK (quantite_disponible >= 0),
    CHECK (quantite_disponible <= quantite_totale)
);

CREATE TABLE IF NOT EXISTS auteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT
);

CREATE TABLE IF NOT EXISTS livre_auteur (
    id_livre INTEGER NOT NULL,
    id_auteur INTEGER NOT NULL,
    PRIMARY KEY (id_livre, id_auteur),
    FOREIGN KEY (id_livre) REFERENCES livre(id),
    FOREIGN KEY (id_auteur) REFERENCES auteur(id)
);

CREATE TABLE IF NOT EXISTS emprunt (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL,
    id_livre INTEGER NOT NULL,
    date_emprunt TEXT,
    date_retour_prevue TEXT,
    date_retour TEXT,
    statut TEXT NOT NULL DEFAULT 'EN_ATTENTE',
    date_demande TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_validation TEXT,

    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id),
    FOREIGN KEY (id_livre) REFERENCES livre(id),

    CHECK (date_retour IS NULL OR date_retour >= date_emprunt)
);

CREATE TABLE IF NOT EXISTS statut (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE IF NOT EXISTS regle (
    cle TEXT PRIMARY KEY,
    valeur TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS reservation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL,
    id_livre INTEGER NOT NULL,
    date_reservation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_statut INTEGER NOT NULL,

    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id),
    FOREIGN KEY (id_livre) REFERENCES livre(id),
    FOREIGN KEY (id_statut) REFERENCES statut(id)
);

CREATE TABLE IF NOT EXISTS livre_detail (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_livre INTEGER NOT NULL UNIQUE,
    description TEXT,
    informations_complementaires TEXT,
    FOREIGN KEY (id_livre) REFERENCES livre(id)
);

CREATE TABLE IF NOT EXISTS disponibilite_livre (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_livre INTEGER NOT NULL UNIQUE,
    statut TEXT NOT NULL DEFAULT 'Disponible',
    remarque TEXT,
    date_mise_a_jour TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_livre) REFERENCES livre(id)
);

ALTER TABLE livre ADD COLUMN image TEXT;

-- Table for password reset tokens
CREATE TABLE IF NOT EXISTS passwords_reset (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_passwords_reset_token ON passwords_reset(token_hash);
CREATE INDEX IF NOT EXISTS idx_passwords_reset_user ON passwords_reset(utilisateur_id);

PRAGMA table_info(livre);


Admin
admin@gmail.com admin123 

Utilisateur
dupont@gmail.com dupont12345

Gestionnaire
gestionnaire@gmail.com gestionnnaire123