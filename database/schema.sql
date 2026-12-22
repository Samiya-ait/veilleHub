
DROP DATABASE  IF EXISTS veilleHub;
CREATE DATABASE veilleHub;
USE veilleHub;

CREATE TABLE formateurs(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL ,
    prenom VARCHAR(100) NOT NULL ,
    email VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE sujets(
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL ,
    category ENUM('front','back','bdd','outils','soft_skills'),
    difficulty INT CHECK(difficulty between 1 AND 3),
    description TEXT,
    created_at DATE DEFAULT(CURRENT_DATE),
    formateur_id INT NOT NULL,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id)
);

CREATE TABLE apprenants(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    class VARCHAR(10) DEFAULT('A1')
);

CREATE TABLE presentations(
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL ,
    presentationDate DATE NOT NULL,
    note INT CHECK(note BETWEEN 0 and 20),
    feedback TEXT,
    UNIQUE (apprenant_id,sujet_id),
    FOREIGN KEY (apprenant_id ) REFERENCES apprenants (id) ON DELETE CASCADE,
    FOREIGN KEY (sujet_id) REFERENCES sujets (id)
);