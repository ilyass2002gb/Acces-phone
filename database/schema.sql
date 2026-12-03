-- ============================================
-- Access Phone & Communication
-- Database Schema + Demo Data
-- ============================================

CREATE DATABASE IF NOT EXISTS stage
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE stage;

-- -------------------------------------------
-- Table: categories
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    icon VARCHAR(50) DEFAULT 'fas fa-tag',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------
-- Table: products
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    old_price DECIMAL(10,2) NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    stock INT DEFAULT 0,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_featured ON products(featured);
CREATE INDEX idx_products_slug ON products(slug);

-- -------------------------------------------
-- Table: users (admin)
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------
-- Table: orders
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_email VARCHAR(100) NULL,
    customer_address TEXT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('pending', 'confirmed', 'processing', 'delivered', 'cancelled') DEFAULT 'pending',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------
-- Table: order_items
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------
-- Table: contact_messages
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------
-- Table: site_settings
-- -------------------------------------------
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL
) ENGINE=InnoDB;

-- ============================================
-- DEMO DATA
-- ============================================

-- Categories
INSERT INTO categories (name, slug, description, icon) VALUES
('Smartphones', 'smartphones', 'Découvrez notre sélection de smartphones dernière génération', 'fas fa-mobile-alt'),
('Tablettes', 'tablettes', 'Tablettes performantes pour travail et divertissement', 'fas fa-tablet-alt'),
('Accessoires', 'accessoires', 'Tous les accessoires pour vos appareils', 'fas fa-headphones'),
('Écouteurs & Casques', 'ecouteurs-casques', 'Audio premium pour une expérience immersive', 'fas fa-headphones-alt'),
('Chargeurs & Câbles', 'chargeurs-cables', 'Chargeurs rapides et câbles de qualité', 'fas fa-bolt'),
('Coques & Protection', 'coques-protection', 'Protégez vos appareils avec style', 'fas fa-shield-alt');

-- Products
INSERT INTO products (category_id, name, slug, description, price, old_price, image, stock, featured) VALUES
-- Smartphones
(1, 'iPhone 15 Pro Max', 'iphone-15-pro-max',
'Le smartphone le plus avancé d''Apple. Puce A17 Pro, système de caméra pro 48MP, écran Super Retina XDR 6.7 pouces, design en titane. Performances exceptionnelles pour la photo, le gaming et la productivité.',
15999.00, 17999.00, 'iphone15pro.png', 25, 1),

(1, 'Samsung Galaxy S24 Ultra', 'samsung-galaxy-s24-ultra',
'L''intelligence artificielle au service de votre quotidien. Écran Dynamic AMOLED 6.8 pouces, caméra 200MP, S Pen intégré, processeur Snapdragon 8 Gen 3. Le summum de la technologie Samsung.',
14999.00, 16499.00, 'samsung-s24.png', 30, 1),

(1, 'Xiaomi 14 Pro', 'xiaomi-14-pro',
'Performance et innovation à prix accessible. Écran LTPO AMOLED 6.73 pouces, Snapdragon 8 Gen 3, caméra Leica 50MP, charge rapide 120W. Un flagship killer incontournable.',
8999.00, NULL, 'xiaomi14pro.png', 40, 1),

(1, 'OPPO Find X7 Ultra', 'oppo-find-x7-ultra',
'La révolution photographique. Double périscope, capteur Hasselblad, écran LTPO 6.82 pouces, batterie 5400mAh. Pour les passionnés de photographie mobile.',
12499.00, 13999.00, 'oppo-findx7.png', 15, 0),

-- Tablettes
(2, 'iPad Pro M4 12.9"', 'ipad-pro-m4',
'La tablette la plus puissante jamais créée. Puce M4, écran Liquid Retina XDR, compatible Apple Pencil Pro. Parfaite pour les créatifs et professionnels.',
13999.00, NULL, 'ipad-pro.jpg', 20, 1),

(2, 'Samsung Galaxy Tab S9 Ultra', 'samsung-galaxy-tab-s9-ultra',
'L''écran le plus immersif. Dynamic AMOLED 14.6 pouces, Snapdragon 8 Gen 2, S Pen inclus, résistant à l''eau IP68.',
11999.00, 13499.00, 'samsung-tab-s9.jpg', 18, 0),

-- Écouteurs & Casques
(4, 'AirPods Pro 2', 'airpods-pro-2',
'Réduction active du bruit adaptative, audio spatial personnalisé, boîtier de charge USB-C, résistance à l''eau et à la sueur IP54.',
3499.00, 3999.00, 'airpods-pro2.jpg', 50, 1),

(4, 'Sony WH-1000XM5', 'sony-wh-1000xm5',
'Le roi de la réduction de bruit. Audio Hi-Res, 30 heures d''autonomie, design ultra-léger et confortable. La référence du marché.',
4299.00, NULL, 'sony-xm5.jpg', 35, 1),

-- Chargeurs & Câbles
(5, 'Chargeur MagSafe 15W', 'chargeur-magsafe-15w',
'Charge sans fil magnétique pour iPhone. Alignement parfait, charge rapide 15W, compatible MagSafe.',
549.00, 699.00, 'magsafe.jpg', 100, 0),

(5, 'Chargeur Rapide 65W GaN', 'chargeur-rapide-65w-gan',
'Technologie GaN compacte. 3 ports (2 USB-C + 1 USB-A), charge rapide PD 3.0, compatible tous appareils.',
399.00, NULL, 'charger-65w.jpg', 80, 0),

-- Coques & Protection
(6, 'Coque iPhone 15 Pro MagSafe', 'coque-iphone-15-pro-magsafe',
'Protection premium en silicone avec aimants MagSafe intégrés. Toucher soyeux, protection anti-choc, disponible en 8 couleurs.',
349.00, 449.00, 'coque-iphone15.jpg', 200, 0),

(6, 'Protection Écran Samsung S24 Ultra', 'protection-ecran-samsung-s24',
'Verre trempé 9H avec filtre lumière bleue. Installation facile avec kit de pose, compatible lecteur d''empreintes.',
199.00, NULL, 'protection-s24.jpg', 150, 0),

-- Accessoires
(3, 'Support Voiture Magnétique', 'support-voiture-magnetique',
'Support magnétique pour tableau de bord et grille d''aération. Rotation 360°, compatible MagSafe et tous smartphones.',
249.00, 349.00, 'support-voiture.jpg', 120, 0),

(3, 'Power Bank 20000mAh', 'power-bank-20000mah',
'Batterie externe haute capacité. Charge rapide 22.5W, 2 ports USB-C + 1 USB-A, affichage LED du niveau de charge.',
599.00, NULL, 'powerbank.jpg', 60, 1);

-- Admin user (password: admin123)
INSERT INTO users (username, password, email, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@accessphone.com', 'Administrateur', 'admin');

-- Site Settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'Access Phone & Communication'),
('site_phone', '+212 6 00 00 00 00'),
('site_email', 'contact@accessphone.com'),
('site_address', '123 Rue Principale, Casablanca, Maroc'),
('site_currency', 'DH'),
('site_facebook', 'https://facebook.com/accessphone'),
('site_instagram', 'https://instagram.com/accessphone'),
('site_whatsapp', '+212600000000');

-- Demo orders
INSERT INTO orders (customer_name, customer_phone, customer_email, customer_address, total, status) VALUES
('Ahmed Benali', '+212 6 12 34 56 78', 'ahmed@email.com', '45 Rue Hassan II, Casablanca', 19498.00, 'delivered'),
('Fatima Zahra', '+212 6 98 76 54 32', 'fatima@email.com', '12 Avenue Mohammed V, Rabat', 3499.00, 'confirmed'),
('Youssef Mansouri', '+212 6 11 22 33 44', 'youssef@email.com', '78 Boulevard Zerktouni, Marrakech', 15598.00, 'pending');

INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 1, 15999.00),
(1, 7, 1, 3499.00),
(2, 7, 1, 3499.00),
(3, 2, 1, 14999.00),
(3, 10, 1, 599.00);

-- Demo contact messages
INSERT INTO contact_messages (name, email, phone, subject, message, is_read) VALUES
('Karim Tazi', 'karim@email.com', '+212 6 55 44 33 22', 'Disponibilité iPhone 15 Pro', 'Bonjour, je voudrais savoir si l''iPhone 15 Pro Max est disponible en couleur titane bleu ? Merci.', 0),
('Sara Idrissi', 'sara@email.com', '+212 6 77 88 99 00', 'Livraison Agadir', 'Est-ce que vous livrez à Agadir ? Quels sont les délais de livraison ? Cordialement.', 1);
