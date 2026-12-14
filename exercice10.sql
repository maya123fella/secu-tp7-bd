-- Exercice 10 : insertion de deux lignes.
INSERT INTO person
VALUES (1, "JOHN", "DOE", 15);

INSERT INTO person
VALUES (2, "BOB", "CARLTON", 9);

-- Exercice 10 : sélection de toutes les colonnes.
SELECT * FROM person;

-- Exercice 10 : sélection de deux colonnes.
SELECT nom, prenom FROM person;

-- Exercice 10 : suppression de la ligne dont l'id est 2.
DELETE FROM person WHERE id = 2;

-- Exercice 10 : modification des points de la ligne dont l'id est 1.
UPDATE person SET points = 18 WHERE id = 1;
