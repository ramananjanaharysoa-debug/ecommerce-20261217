-- Ajouter la catégorie Accessoires si elle n'existe pas
INSERT INTO categorie (nom, description, image)
SELECT 'Accessoires', 'Les détails qui complètent votre style.', 'women-01.jpg'
WHERE NOT EXISTS (
    SELECT 1 FROM categorie WHERE nom = 'Accessoires'
);

-- Créer la table produit
CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

-- Produits Femmes
INSERT INTO produit (nom, prix, description, photo, categorie_id) VALUES
('New Green Jacket', 75.00, 'Veste verte, coupe droite.', 'assets/images/women-01.jpg', 1),
('Classic Dress', 45.00, 'Robe simple, du jour au soir.', 'assets/images/women-02.jpg', 1),
('Spring Collection', 130.00, 'Ensemble de printemps.', 'assets/images/women-03.jpg', 1);

-- Produits Hommes
INSERT INTO produit (nom, prix, description, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Tenue de printemps.', 'assets/images/men-01.jpg', 2),
('Air Force 1 X', 90.00, 'Basket basse blanche.', 'assets/images/men-02.jpg', 2),
('Love Nana 20', 150.00, 'Sweat à capuche.', 'assets/images/men-03.jpg', 2);

-- Produits Enfants
INSERT INTO produit (nom, prix, description, photo, categorie_id) VALUES
('School Collection', 80.00, 'Tenue d’école.', 'assets/images/kid-01.jpg', 3),
('Summer Cap', 12.00, 'Casquette d’été.', 'assets/images/kid-02.jpg', 3),
('Classic Kid', 30.00, 'Tenue enfant, résistante.', 'assets/images/kid-03.jpg', 3);
