CREATE TABLE produit (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    nom          TEXT NOT NULL,
    prix         REAL NOT NULL,
    description  TEXT,
    note         INTEGER NOT NULL DEFAULT 5 CHECK (note BETWEEN 1 AND 5),
    photo        TEXT,
    categorie_id INTEGER NOT NULL REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring',   120, 'Une veste légère pour le printemps.',        5, 'men-01.jpg',   1),
('Air Force 1 X',     90, 'Baskets confortables pour tous les jours.',  4, 'men-02.jpg',   1),
('Love Nana',        150, 'Pièce tendance de la saison.',               3, 'men-03.jpg',   1),
('Summer Dress',      80, 'Robe fluide pour l''été.',                   5, 'women-01.jpg', 2),
('Elegant Coat',     140, 'Manteau élégant et chaud.',                  4, 'women-02.jpg', 2),
('Casual Sneakers',   95, 'Baskets décontractées.',                     4, 'women-03.jpg', 2),
('Kid Hoodie',        45, 'Sweat à capuche très doux.',                 5, 'kid-01.jpg',   3),
('Mini Sneakers',     55, 'Petites baskets résistantes.',               4, 'kid-02.jpg',   3),
('Play Set',          35, 'Ensemble confortable pour jouer.',           3, 'kid-03.jpg',   3);