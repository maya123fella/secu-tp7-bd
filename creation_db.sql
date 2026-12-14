-- Exercice 4 : création de la base de données demandée.
CREATE DATABASE db_persons;

-- Exercice 6 : sélection de la base de données.
USE db_persons;

-- Exercice 6 : création de la table person avec les colonnes imposées.
CREATE TABLE person (
    id INT PRIMARY KEY,
    nom VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);
