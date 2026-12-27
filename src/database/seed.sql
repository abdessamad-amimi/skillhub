INSERT INTO categories (nom) VALUES
('Developpement Web'),
('Design'),
('Marketing Digital'),
('Data'),
('Management');

INSERT INTO formateurs (nom) VALUES
('Ahmed Benali'),
('Sara Amrani'),
('Youssef Alaoui'),
('Fatima Zahra');

INSERT INTO formations (
    intitule,
    description,
    categorie_id,
    formateur_id,
    niveau,
    duree,
    prix,
    date_debut,
    nombre_places,
    image,
    statut
) VALUES

(
    'PHP et MySQL',
    'Apprendre le developpement Backend avec PHP et MySQL.',
    1, 1,
    'Debutant',
    40,
    2500,
    '2027-01-10',
    20,
    'https://images.unsplash.com/photo-1516321318423-f06f85e504b3',
    'Disponible'
),

(
    'Laravel avance',
    'Developper des applications web avec Laravel.',
    1, 3,
    'Avance',
    50,
    3500,
    '2027-01-15',
    15,
    'https://images.unsplash.com/photo-1498050108023-c5249f4df085',
    'Disponible'
),

(
    'UI/UX Design',
    'Decouvrir les principes du design et de lexperience utilisateur.',
    2, 2,
    'Debutant',
    30,
    1800,
    '2027-01-20',
    25,
    'https://images.unsplash.com/photo-1561070791-2526d30994b5',
    'Disponible'
),

(
    'Digital Marketing',
    'Maîtriser les strategies du marketing digital.',
    3, 4,
    'Intermediaire',
    35,
    2200,
    '2027-02-01',
    20,
    'https://images.unsplash.com/photo-1460925895917-afdab827c52f',
    'Disponible'
),

(
    'Data Analysis avec Python',
    'Analyser et visualiser des donnees avec Python.',
    4, 1,
    'Intermediaire',
    45,
    3000,
    '2027-02-10',
    18,
    'https://images.unsplash.com/photo-1551288049-bebda4e38f71',
    'Complet'
),

(
    'Leadership et Management',
    'Developper les competences de leadership.',
    5, 4,
    'Avance',
    20,
    1500,
    '2027-02-15',
    12,
    'https://images.unsplash.com/photo-1521737711867-e3b97375f902',
    'Disponible'
);