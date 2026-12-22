INSERT INTO formateurs (nom, prenom, email) VALUES
('Ahmed', 'Sara', 'sara@gmail.com'),
('Benali', 'Youssef', 'youssef@gmail.com'),
('El Amrani', 'Salma', 'salma@gmail.com');

INSERT INTO sujets (titre, category, difficulty, description, formateur_id) VALUES
('Introduction au HTML', 'front', 1, 'Les bases du HTML5', 1),
('CSS Flexbox et Grid', 'front', 2, 'Mise en page avec CSS', 1),
('JavaScript avancé', 'front', 3, 'Concepts avancés de JavaScript', 1),
('Introduction à PHP', 'back', 1, 'Les bases du PHP', 2),
('API REST avec PHP', 'back', 3, 'Création d API REST', 2),
('Introduction à SQL', 'bdd', 1, 'Les bases des bases de données', 2),
('Les jointures SQL', 'bdd', 2, 'INNER JOIN et LEFT JOIN', 2),
('Docker pour développeurs', 'outils', 2, 'Conteneurisation avec Docker', 3),
('Git et GitHub', 'outils', 1, 'Gestion de versions', 3),
('Communication en équipe', 'soft_skills', 2, 'Communication professionnelle', 3);

INSERT INTO apprenants (nom, prenom, email, class) VALUES
('Alaoui', 'Amine', 'amine@gmail.com', 'A1'),
('Bennani', 'Lina', 'lina@gmail.com', 'A1'),
('Tazi', 'Omar', 'omar@gmail.com', 'A1'),
('Fassi', 'Nour', 'nour@gmail.com', 'A1'),
('Idrissi', 'Adam', 'adam@gmail.com', 'A1'),
('Karimi', 'Maya', 'maya@gmail.com', 'A1'),
('Saidi', 'Yassine', 'yassine@gmail.com', 'A1'),
('Rami', 'Salma', 'salma.r@gmail.com', 'A1'),
('Haddad', 'Mehdi', 'mehdi@gmail.com', 'A1'),
('Berrada', 'Aya', 'aya@gmail.com', 'A1'),
('Mansouri', 'Anas', 'anas@gmail.com', 'A1'),
('Chraibi', 'Ines', 'ines@gmail.com', 'A1');

INSERT INTO presentations
(apprenant_id, sujet_id, presentationDate, note, feedback)
VALUES
(1, 1, '2026-12-01', 16, 'Très bonne présentation'),
(2, 1, '2026-12-02', 14, 'Bon travail'),
(3, 2, '2026-12-03', 18, 'Excellent travail'),
(4, 3, '2026-12-04', 12, 'Peut mieux faire'),
(5, 4, '2026-12-05', 15, 'Bonne maîtrise'),
(6, 5, '2026-12-06', 17, 'Très bien'),
(7, 6, '2026-12-07', 13, 'Présentation correcte'),
(8, 7, '2026-12-08', 19, 'Excellent'),
(9, 8, '2026-12-09', 11, 'Des améliorations nécessaires'),
(10, 6, '2026-12-10', 16, 'Bon travail'),
(11, 2, '2026-12-11', NULL, NULL),
(2, 3, '2026-12-12', NULL, NULL),
(3, 4, '2026-12-13', NULL, NULL),
(4, 5, '2026-12-14', 14, 'Bonne progression'),
(5, 6, '2026-12-15', 18, 'Excellent travail');