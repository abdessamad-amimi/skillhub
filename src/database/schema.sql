CREATE DATABASE IF NOT EXISTS skillhub_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE skillhub_db;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL
);

CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,

    categorie_id INT NOT NULL,
    formateur_id INT NOT NULL,

    niveau ENUM('Débutant', 'Intermédiaire', 'Avancé') NOT NULL,

    duree INT UNSIGNED NOT NULL,
    prix DECIMAL(10,2) NOT NULL,

    date_debut DATE NOT NULL,
    nombre_places INT UNSIGNED NOT NULL,

    image VARCHAR(2048) NOT NULL,

    statut ENUM('Disponible', 'Complet', 'Annulé')
        NOT NULL DEFAULT 'Disponible',

    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_duree CHECK (duree > 0),
    CONSTRAINT chk_prix CHECK (prix >= 0),
    CONSTRAINT chk_places CHECK (nombre_places > 0),

    CONSTRAINT fk_formation_categorie
        FOREIGN KEY (categorie_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_formation_formateur
        FOREIGN KEY (formateur_id)
        REFERENCES formateurs(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

USE skillhub_db;