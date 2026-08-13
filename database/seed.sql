USE senshop_db;

-- Utilisateurs de test
INSERT INTO users (email, password_hash, full_name, phone, role, points) VALUES
('admin@ecom.sn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Système', '771234567', 'admin', 0),
('manager@ecom.sn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Gestionnaire Stock', '771234568', 'advanced', 0),
('client@ecom.sn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Client Test', '771234569', 'standard', 150);

-- Catégories
INSERT INTO categories (name, description) VALUES
('Électronique', 'Appareils électroniques et accessoires'),
('Vêtements', 'Vêtements pour hommes, femmes et enfants'),
('Maison', 'Articles de maison et décoration'),
('Beauté', 'Produits de beauté et soins'),
('Sports', 'Équipements et vêtements de sport');

-- Sous-catégories
INSERT INTO categories (name, parent_id, description) VALUES
('Smartphones', 1, 'Téléphones mobiles et smartphones'),
('Ordinateurs', 1, 'Ordinateurs portables et de bureau'),
('T-shirts', 2, 'T-shirts pour hommes et femmes'),
('Jeans', 2, 'Jeans et pantalons'),
('Meubles', 3, 'Meubles pour la maison'),
('Décoration', 3, 'Articles de décoration intérieure'),
('Soins visage', 4, 'Produits de soins du visage'),
('Maquillage', 4, 'Produits de maquillage'),
('Équipement sportif', 5, 'Équipements pour le sport'),
('Vêtements sport', 5, 'Tenues de sport');

-- Produits
INSERT INTO products (category_id, name, description, price, stock_quantity, image_url) VALUES
(6, 'iPhone 15 Pro', 'Dernier smartphone Apple avec appareil photo pro', 1200000, 15, 'iphone15.jpg'),
(6, 'Samsung Galaxy S24', 'Smartphone Android haut de gamme', 950000, 20, 'galaxys24.jpg'),
(7, 'MacBook Pro 16"', 'Ordinateur portable Apple M3 Pro', 2500000, 8, 'macbookpro.jpg'),
(8, 'T-shirt Uniqlo', 'T-shirt en coton de qualité', 25000, 50, 'tshirt.jpg'),
(9, 'Jeans Levi\'s 501', 'Jean classique coupe droite', 50000, 30, 'levis.jpg'),
(11, 'Canapé en cuir', 'Canapé en cuir véritable 3 places', 350000, 5, 'canape.jpg'),
(12, 'Lampe de bureau', 'Lampe LED design', 15000, 25, 'lampe.jpg'),
(13, 'Crème hydratante', 'Crème visage hydratante', 12000, 40, 'creme.jpg'),
(14, 'Rouge à lèvres', 'Rouge à lèvres longue tenue', 5000, 60, 'rouge.jpg'),
(15, 'Corde à sauter', 'Corde à sauter professionnelle', 8000, 35, 'corde.jpg');

-- Commandes
INSERT INTO orders (user_id, order_number, total_amount, shipping_fee, status, payment_method, shipping_address) VALUES
(3, 'SEN20240101ABC123', 75000, 1500, 'delivered', 'wave', 'Dakar, Sénégal'),
(3, 'SEN20240102DEF456', 120000, 2000, 'shipped', 'orange_money', 'Thiès, Sénégal'),
(3, 'SEN20240103GHI789', 50000, 0, 'pending', 'free_money', 'Dakar, Sénégal');

-- Détails des commandes
INSERT INTO order_items (order_id, product_id, quantity, unit_price, total_price) VALUES
(1, 4, 2, 25000, 50000),
(1, 5, 1, 50000, 50000),
(2, 1, 1, 1200000, 1200000),
(3, 6, 1, 350000, 350000);

-- Avis
INSERT INTO reviews (user_id, product_id, rating, comment) VALUES
(3, 4, 5, 'Excellent produit, très confortable !'),
(3, 5, 4, 'Bon jean, taille parfaite'),
(3, 1, 5, 'Smartphone incroyable !');

-- Coupons
INSERT INTO coupons (code, discount_type, discount_value, min_order_amount, max_discount, end_date) VALUES
('BIENVENUE10', 'percentage', 10, 50000, 10000, DATE_ADD(NOW(), INTERVAL 30 DAY)),
('SUMMER20', 'percentage', 20, 100000, 20000, DATE_ADD(NOW(), INTERVAL 60 DAY)),
('LOYALTY50', 'fixed', 50, 10000, NULL, DATE_ADD(NOW(), INTERVAL 90 DAY));

-- Points de fidélité
INSERT INTO loyalty_points (user_id, points, source, reference_id) VALUES
(3, 100, 'purchase', 1),
(3, 50, 'review', 1);

-- Livraisons
INSERT INTO deliveries (order_id, delivery_status, tracking_number) VALUES
(1, 'delivered', 'TRK20240101001'),
(2, 'in_transit', 'TRK20240102002');

-- Journal d'audit
INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details, ip_address) VALUES
(1, 'LOGIN', 'USER', 1, '{"status": "success"}', '127.0.0.1'),
(1, 'PRODUCT_CREATED', 'PRODUCT', 1, '{"name": "iPhone 15 Pro"}', '127.0.0.1'),
(1, 'ORDER_UPDATED', 'ORDER', 1, '{"status": "delivered"}', '127.0.0.1');