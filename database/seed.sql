PRAGMA foreign_keys = ON;


INSERT OR IGNORE INTO users (id, nom, prenom, email, password_hash, telephone, role) VALUES
  (1, 'Rakotoarimalala', 'Lofo', 'admin@boutique.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+261 34 00 100 01', 'admin'),
  (2, 'Rabe', 'Lucas', 'gestionnaire@boutique.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+261 32 00 100 02', 'gestionnaire'),
  (3, 'Andria', 'Miora', 'client@boutique.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+261 33 00 100 03', 'utilisateur');

INSERT OR IGNORE INTO categories (id, nom) VALUES
  (1, 'Clubs'),
  (2, 'Sélections'),
  (3, 'Rétro');

INSERT OR IGNORE INTO products (id, category_id, nom, equipe, saison, prix, stock, deleted_at) VALUES
  (1, 1, 'Maillot domicile 2026', 'Real Madrid', '2026/2027', 85000, 18, NULL),
  (2, 1, 'Maillot extérieur 2026', 'FC Barcelone', '2026/2027', 82000, 14, NULL),
  (3, 1, 'Maillot third 2026', 'Paris Saint-Germain', '2026/2027', 80000, 10, NULL),
  (4, 2, 'Maillot domicile Barea', 'Madagascar', '2026/2027', 65000, 25, NULL),
  (5, 2, 'Maillot extérieur 2026', 'France', '2026/2027', 78000, 12, NULL),
  (6, 3, 'Maillot collector 1998', 'Brésil', '1998/1999', 95000, 6, NULL),
  (7, 1, 'Maillot archivé 2023', 'Manchester City', '2023/2024', 70000, 0, '2026-01-15 10:00:00');

INSERT OR IGNORE INTO customers (id, nom, prenom, email, telephone, adresse, deleted_at) VALUES
  (1, 'Randria', 'Hery', 'hery.randria@example.mg', '+261 34 11 223 34', 'Analakely, Antananarivo', NULL),
  (2, 'Rasoa', 'Fanja', 'fanja.rasoa@example.mg', '+261 32 44 556 67', 'Ivandry, Antananarivo', NULL),
  (3, 'Rakoto', 'Tiana', NULL, '+261 33 77 889 90', 'Ampefiloha, Antananarivo', NULL),
  (4, 'Ravelo', 'Soa', 'soa.ravelo@example.mg', '+261 34 99 001 12', 'Toamasina', '2026-02-01 14:30:00');

INSERT OR IGNORE INTO orders (id, customer_id, user_id, status_id, total, created_at) VALUES
  (1, 1, 2, (SELECT id FROM order_statuses WHERE code = 'delivered'), 235000, '2026-11-12 09:15:00'),
  (2, 2, 2, (SELECT id FROM order_statuses WHERE code = 'validated'), 160000, '2026-11-28 15:40:00'),
  (3, 3, 2, (SELECT id FROM order_statuses WHERE code = 'draft'),      95000, '2026-12-05 11:20:00'),
  (4, 1, 2, (SELECT id FROM order_statuses WHERE code = 'cancelled'),  82000, '2026-11-04 16:05:00');

INSERT OR IGNORE INTO order_lines (id, order_id, product_id, taille, quantite, prix_unitaire) VALUES
  (1, 1, 1, 'L', 2, 85000),
  (2, 1, 4, 'M', 1, 65000),
  (3, 2, 3, 'XL', 2, 80000),
  (4, 3, 6, 'L', 1, 95000),
  (5, 4, 2, 'M', 1, 82000);

  UPDATE products SET image = 'b5fe7aad2161846ce3bfb30e90fe3523.jpg' WHERE equipe = 'FC Barcelone';
  UPDATE products SET image = 'cd7b40704e40dc6778f04ce69508e02d.jpg' WHERE equipe = 'Real Madrid';
  UPDATE products SET image = '5a41ecb0b99fac4fd97d7a0ae5fd8cfe.jpg' WHERE equipe = 'Paris Saint-Germain';
  UPDATE products SET image = '870e34882bc4dc22e68807baa4fd3881.jpg' WHERE equipe = 'Madagascar';
  UPDATE products SET image = '9f73d62669a5b1fad93ec2fc2ca88d0d.jpg' WHERE equipe = 'France';
  UPDATE products SET image = '06ba220bf4e0daac91f5e434875d4ffa.jpg' WHERE equipe = 'Brésil';
  