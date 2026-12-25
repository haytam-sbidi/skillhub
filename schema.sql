SET NAMES utf8mb4;
CREATE TABLE formation(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    intitulee VARCHAR(255) NOT NULL ,
    descr TEXT,
    categorie VARCHAR(255),
    Nom_du_formateur VARCHAR (50) NOT NULL,
    niveau ENUM('Debutant', 'Intermediaire', 'Avance') NOT NULL,
    Duree INT NOT NULL CHECK(Duree > 0),
    prix DECIMAL (10,2) NOT NULL DEFAULT 0 CHECK(prix >= 0),
    date_debut DATE NOT NULL,
    nombre_places INT NOT NULL CHECK(nombre_places > 0),
    imag TEXT,
    statut ENUM('Disponible', 'Complet', 'Annule') NOT NULL DEFAULT 'Disponible',
    date_creation DATE
);