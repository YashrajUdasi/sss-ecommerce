-- =====================================================
-- NexGen Gaming Store - Complete Database (v3)
-- Real product images, storage variants, INR pricing
-- =====================================================

DROP DATABASE IF EXISTS nexgen_store;

CREATE DATABASE nexgen_store
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE nexgen_store;

-- USERS TABLE
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('customer', 'admin') DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- PRODUCTS TABLE
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  description TEXT,
  price DECIMAL(12, 2) NOT NULL,
  category ENUM('normal_laptop', 'gaming_laptop', 'console') NOT NULL,
  brand VARCHAR(100) NOT NULL,
  image VARCHAR(500) DEFAULT 'default.png',
  specs JSON,
  rating DECIMAL(2, 1) DEFAULT 0.0,
  stock INT DEFAULT 0,
  featured TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- PRODUCT VARIANTS (Storage Options with different prices)
CREATE TABLE product_variants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  variant_name VARCHAR(100) NOT NULL,
  price DECIMAL(12, 2) NOT NULL,
  stock INT DEFAULT 0,
  sort_order INT DEFAULT 0,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- CART TABLE (now includes variant)
CREATE TABLE cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  variant_id INT DEFAULT NULL,
  quantity INT DEFAULT 1,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE SET NULL,
  UNIQUE KEY unique_cart_item (user_id, product_id, variant_id)
) ENGINE=InnoDB;

-- ORDERS TABLE
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(12, 2) NOT NULL,
  customer_name VARCHAR(100) NOT NULL,
  address TEXT NOT NULL,
  phone VARCHAR(20) NOT NULL,
  status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ORDER ITEMS TABLE (includes variant)
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  variant_id INT DEFAULT NULL,
  variant_name VARCHAR(100) DEFAULT NULL,
  quantity INT NOT NULL,
  price DECIMAL(12, 2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- ADMIN USER (password = "password")
-- =====================================================
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@nexgen.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ===========================================================================================
-- NORMAL USAGE LAPTOPS
-- ===========================================================================================
INSERT INTO products (id, name, description, price, category, brand, image, specs, rating, stock, featured) VALUES

(1, 'HP Pavilion 15',
 'The HP Pavilion 15 is the perfect everyday companion for work, study and entertainment. Featuring a full HD IPS display with micro-edge bezels, Bang & Olufsen audio, and a sleek silver chassis that fits any workspace.',
 54990.00, 'normal_laptop', 'HP',
 'https://i.imgur.com/8KQFJfV.png',
 '{"Processor": "Intel Core i5-1335U (12th Gen)", "RAM": "16GB DDR4 3200MHz", "Storage": "512GB PCIe NVMe SSD", "Display": "15.6 inch FHD IPS (1920x1080)", "Graphics": "Intel Iris Xe", "Battery": "Up to 8 hours", "OS": "Windows 11 Home", "Weight": "1.75 kg"}',
 4.3, 25, 1),

(2, 'Dell Inspiron 15 3520',
 'Dell Inspiron 15 combines productivity and portability in a refined package. The ComfortView display reduces harmful blue light for long work sessions. Carbon fiber keyboard deck ensures a premium feel.',
 49990.00, 'normal_laptop', 'Dell',
 'https://i.imgur.com/8Zb0ZUy.png',
 '{"Processor": "Intel Core i5-1235U (12th Gen)", "RAM": "8GB DDR4 2666MHz", "Storage": "512GB SSD", "Display": "15.6 inch FHD WVA Anti-Glare", "Graphics": "Intel UHD Graphics", "Battery": "Up to 7 hours", "OS": "Windows 11 Home", "Weight": "1.85 kg"}',
 4.2, 30, 0),

(3, 'Apple MacBook Air M2',
 'The incredibly thin MacBook Air with the Apple M2 chip delivers blazing-fast performance in a fanless design. The stunning Liquid Retina display, MagSafe charging, and up to 18 hours of battery life make it the ultimate productivity machine.',
 114900.00, 'normal_laptop', 'Apple',
 'https://i.imgur.com/4kPiKbS.png',
 '{"Processor": "Apple M2 (8-core CPU, 8-core GPU)", "RAM": "8GB Unified Memory", "Storage": "256GB SSD", "Display": "13.6 inch Liquid Retina (2560x1664)", "Graphics": "Integrated 8-core GPU", "Battery": "Up to 18 hours", "OS": "macOS Sonoma", "Weight": "1.24 kg"}',
 4.8, 15, 1),

(4, 'Lenovo IdeaPad Slim 3',
 'Lenovo IdeaPad Slim 3 delivers all-day performance in a lightweight and stylish chassis. With Dolby Audio speakers, a privacy shutter camera, and rapid charge technology, it is built for the modern professional.',
 42990.00, 'normal_laptop', 'Lenovo',
 'https://i.imgur.com/YTxVkR7.png',
 '{"Processor": "AMD Ryzen 5 7520U", "RAM": "8GB DDR5 4800MHz", "Storage": "512GB PCIe SSD", "Display": "15.6 inch FHD IPS (1920x1080)", "Graphics": "AMD Radeon Graphics", "Battery": "Up to 10 hours", "OS": "Windows 11 Home", "Weight": "1.63 kg"}',
 4.1, 35, 0),

(5, 'ASUS VivoBook 15',
 'ASUS VivoBook 15 brings style and substance together. The NanoEdge display maximizes your viewing area, while the fingerprint sensor and ErgoLift hinge provide everyday comfort and security.',
 47990.00, 'normal_laptop', 'ASUS',
 'https://i.imgur.com/LDwCfXJ.png',
 '{"Processor": "Intel Core i5-1235U (12th Gen)", "RAM": "16GB DDR4", "Storage": "512GB NVMe SSD", "Display": "15.6 inch FHD NanoEdge", "Graphics": "Intel Iris Xe", "Battery": "Up to 6 hours", "OS": "Windows 11 Home", "Weight": "1.7 kg"}',
 4.2, 28, 0),

(6, 'Acer Aspire 5 A515',
 'Acer Aspire 5 is a value champion packed with productivity features. The wide viewing angle IPS display is great for presentations, streaming and everyday multitasking at an unbeatable price.',
 38990.00, 'normal_laptop', 'Acer',
 'https://i.imgur.com/P4nkMvH.png',
 '{"Processor": "Intel Core i5-1240P (12th Gen)", "RAM": "8GB DDR4", "Storage": "512GB SSD", "Display": "15.6 inch FHD IPS", "Graphics": "Intel Iris Xe", "Battery": "Up to 8 hours", "OS": "Windows 11 Home", "Weight": "1.76 kg"}',
 4.0, 40, 0),

(7, 'Lenovo ThinkPad E14 Gen 5',
 'Built for business, the ThinkPad E14 features the legendary ThinkPad keyboard, military-grade MIL-STD-810H durability testing, and robust security features. The professional workhorse trusted by enterprises worldwide.',
 72990.00, 'normal_laptop', 'Lenovo',
 'https://i.imgur.com/qrXw2Gj.png',
 '{"Processor": "Intel Core i5-1340P (13th Gen)", "RAM": "16GB DDR5 4800MHz", "Storage": "512GB PCIe Gen4 SSD", "Display": "14 inch FHD IPS (1920x1080)", "Graphics": "Intel Iris Xe", "Battery": "Up to 12 hours", "OS": "Windows 11 Pro", "Weight": "1.64 kg"}',
 4.5, 18, 1),

(8, 'HP 15s-fq5330TU',
 'HP 15s is perfect for students and entry-level professionals. With its micro-edge display, long battery life, and HP Fast Charge, it handles everyday computing tasks with ease at an unbeatable price point.',
 34990.00, 'normal_laptop', 'HP',
 'https://i.imgur.com/VjMbwKz.png',
 '{"Processor": "Intel Core i3-1215U (12th Gen)", "RAM": "8GB DDR4", "Storage": "256GB NVMe SSD", "Display": "15.6 inch FHD Micro-edge", "Graphics": "Intel UHD Graphics", "Battery": "Up to 7 hours", "OS": "Windows 11 Home", "Weight": "1.69 kg"}',
 3.9, 45, 0),

-- ===========================================================================================
-- GAMING LAPTOPS
-- ===========================================================================================

(9, 'ASUS ROG Strix G16 (2024)',
 'The ROG Strix G16 is built to dominate competitive gaming. The 13th Gen Intel Core i9 paired with NVIDIA RTX 4070 delivers desktop-grade performance. 240Hz QHD display ensures buttery smooth gameplay with Dolby Vision.',
 134990.00, 'gaming_laptop', 'ASUS',
 'https://i.imgur.com/hXvVJMb.png',
 '{"Processor": "Intel Core i9-13980HX", "RAM": "32GB DDR5 4800MHz", "Storage": "1TB PCIe Gen4 NVMe SSD", "Display": "16 inch QHD 240Hz G-Sync", "Graphics": "NVIDIA GeForce RTX 4070 8GB", "Battery": "90Wh (up to 8 hrs)", "Cooling": "ROG Intelligent Cooling", "Weight": "2.5 kg"}',
 4.8, 12, 1),

(10, 'MSI Raider GE78 HX',
 'MSI Raider GE78 HX is a premium powerhouse featuring a breathtaking 17-inch Mini-LED display with 1000 nits brightness and RTX 4080. Every frame is a masterpiece in both gaming and content creation.',
 194990.00, 'gaming_laptop', 'MSI',
 'https://i.imgur.com/SQ5kKmP.png',
 '{"Processor": "Intel Core i9-13950HX (24 cores)", "RAM": "64GB DDR5 5600MHz", "Storage": "2TB NVMe Gen4 SSD", "Display": "17 inch UHD+ 144Hz Mini-LED", "Graphics": "NVIDIA GeForce RTX 4080 12GB", "Battery": "99.9Wh", "Cooling": "Cooler Boost 5", "Weight": "3.1 kg"}',
 4.9, 6, 1),

(11, 'Acer Predator Helios Neo 16',
 'Predator Helios Neo 16 brings premium gaming to an accessible price. AeroBlade 3D fans and liquid metal thermal compound keep temperatures in check during intense gaming marathons.',
 109990.00, 'gaming_laptop', 'Acer',
 'https://i.imgur.com/1T3WVKG.png',
 '{"Processor": "Intel Core i7-13700HX", "RAM": "16GB DDR5 4800MHz", "Storage": "512GB PCIe Gen4 NVMe SSD", "Display": "16 inch WQXGA 165Hz IPS", "Graphics": "NVIDIA GeForce RTX 4060 8GB", "Battery": "76Wh", "Cooling": "AeroBlade 3D Fan", "Weight": "2.6 kg"}',
 4.5, 18, 0),

(12, 'Lenovo Legion Pro 7i Gen 8',
 'Legion Pro 7i combines raw power with refined design. The 16-inch WQXGA display covers 100% DCI-P3 and the custom vapor chamber delivers exceptional thermal performance.',
 159990.00, 'gaming_laptop', 'Lenovo',
 'https://i.imgur.com/gJxLMbS.png',
 '{"Processor": "Intel Core i9-13900HX", "RAM": "32GB DDR5 5600MHz", "Storage": "1TB PCIe Gen4 NVMe SSD", "Display": "16 inch WQXGA 240Hz IPS", "Graphics": "NVIDIA GeForce RTX 4070 Ti 8GB", "Battery": "99.99Wh", "Cooling": "Coldfront 5.0 Vapor Chamber", "Weight": "2.8 kg"}',
 4.7, 10, 0),

(13, 'Dell Alienware m18 R2',
 'The Alienware m18 R2 is the ultimate desktop replacement. Its massive 18-inch QHD+ display at 480Hz, Cherry MX mechanical keyboard, and RTX 4090 GPU create the most immersive mobile gaming experience ever built.',
 299990.00, 'gaming_laptop', 'Dell',
 'https://i.imgur.com/m2R8kYJ.png',
 '{"Processor": "Intel Core i9-14900HX", "RAM": "64GB DDR5 5600MHz", "Storage": "4TB NVMe SSD (2x2TB RAID 0)", "Display": "18 inch QHD+ 480Hz", "Graphics": "NVIDIA GeForce RTX 4090 16GB", "Battery": "97Wh", "Keyboard": "Cherry MX Mechanical", "Weight": "4.04 kg"}',
 4.9, 4, 1),

(14, 'ASUS TUF Gaming A15 (2024)',
 'TUF Gaming A15 is built tough for the battlefield with military-grade MIL-STD-810H durability. Self-cleaning cooling system and 144Hz display make it a reliable companion at a great price.',
 79990.00, 'gaming_laptop', 'ASUS',
 'https://i.imgur.com/kDxZ5eO.png',
 '{"Processor": "AMD Ryzen 7 7735HS", "RAM": "16GB DDR5 4800MHz", "Storage": "512GB PCIe Gen4 NVMe SSD", "Display": "15.6 inch FHD 144Hz IPS", "Graphics": "NVIDIA GeForce RTX 4050 6GB", "Battery": "76Wh", "Cooling": "Self-cleaning Arc Flow Fans", "Weight": "2.2 kg"}',
 4.3, 22, 0),

(15, 'HP OMEN Transcend 16',
 'HP OMEN Transcend 16 is the thinnest gaming laptop in its class at just 16.9mm. Despite the ultra-slim profile, it packs an RTX 4070 and a brilliant 2.5K OLED display with 100% DCI-P3 color accuracy.',
 149990.00, 'gaming_laptop', 'HP',
 'https://i.imgur.com/dH5nV7m.png',
 '{"Processor": "Intel Core i9-13900H", "RAM": "32GB DDR5 4800MHz", "Storage": "1TB PCIe Gen4 NVMe SSD", "Display": "16 inch 2.5K OLED 240Hz", "Graphics": "NVIDIA GeForce RTX 4070 8GB", "Battery": "83Wh", "Cooling": "OMEN Tempest Cooling", "Weight": "2.17 kg"}',
 4.6, 9, 0),

(16, 'MSI Katana 15 B13VFK',
 'MSI Katana 15 is a budget-friendly gaming warrior that punches above its weight. The RTX 4060 and 144Hz refresh rate deliver smooth gaming even in the most demanding AAA titles.',
 84990.00, 'gaming_laptop', 'MSI',
 'https://i.imgur.com/9F2hqWs.png',
 '{"Processor": "Intel Core i7-13620H", "RAM": "16GB DDR5 4800MHz", "Storage": "512GB PCIe Gen4 NVMe SSD", "Display": "15.6 inch FHD 144Hz IPS", "Graphics": "NVIDIA GeForce RTX 4060 8GB", "Battery": "53.5Wh", "Cooling": "Cooler Boost 5", "Weight": "2.25 kg"}',
 4.2, 20, 0),

-- ===========================================================================================
-- CONSOLES — PLAYSTATION
-- ===========================================================================================

(17, 'PlayStation 5 Slim Digital Edition',
 'Experience lightning-fast loading with the custom SSD, deeper immersion with haptic feedback and adaptive triggers, and stunning PS5 exclusives. The slim redesign is 30% smaller than the original PS5.',
 44990.00, 'console', 'Sony',
 'https://i.imgur.com/vN5sYMj.png',
 '{"Storage": "1TB Custom SSD", "Resolution": "Up to 4K 120Hz / 8K", "Audio": "Tempest 3D AudioTech", "Ray Tracing": "Hardware-accelerated", "Connectivity": "WiFi 6, Bluetooth 5.1, USB-C", "Controller": "DualSense Wireless", "Type": "Home Console"}',
 4.8, 20, 1),

(18, 'PlayStation 5 Pro',
 'The most powerful PlayStation ever built. PS5 Pro delivers 45% faster GPU rendering, advanced ray tracing, and PlayStation Spectral Super Resolution (PSSR) AI upscaling. Games have never looked this good.',
 59990.00, 'console', 'Sony',
 'https://i.imgur.com/K8vF3xD.png',
 '{"Storage": "2TB Custom SSD", "GPU": "Enhanced GPU (45% faster)", "Resolution": "Up to 8K", "Audio": "Tempest 3D AudioTech", "AI Upscaling": "PSSR (PlayStation Spectral Super Resolution)", "Connectivity": "WiFi 7, Bluetooth 5.1", "Controller": "DualSense Wireless", "Type": "Home Console"}',
 4.9, 8, 1),

(19, 'PlayStation 4 Slim 500GB',
 'The PS4 Slim is the perfect entry into PlayStation gaming. With an enormous library of over 4000+ games, reliable performance, and great exclusives, it remains one of the best value gaming consoles available.',
 27990.00, 'console', 'Sony',
 'https://i.imgur.com/T8pqrFN.png',
 '{"Storage": "500GB HDD", "Resolution": "Up to 1080p", "Connectivity": "WiFi, Bluetooth 4.0, HDMI", "Controller": "DualShock 4 Wireless", "Audio": "Dolby Digital 5.1", "Type": "Home Console"}',
 4.5, 30, 0),

-- ===========================================================================================
-- CONSOLES — XBOX
-- ===========================================================================================

(20, 'Xbox Series X',
 'The fastest, most powerful Xbox ever. 12 teraflops of processing power delivers true 4K gaming at up to 120fps. Quick Resume lets you switch between multiple games instantly. Xbox Game Pass included.',
 49990.00, 'console', 'Microsoft',
 'https://i.imgur.com/bNxMHFS.png',
 '{"Storage": "1TB Custom NVMe SSD", "Resolution": "Up to 4K at 120fps / 8K", "Processor": "Custom AMD Zen 2 (3.8 GHz)", "GPU": "12 TFLOPS RDNA 2", "Audio": "Dolby Atmos, DTS:X", "Connectivity": "WiFi 6, Ethernet, HDMI 2.1", "Type": "Home Console"}',
 4.7, 16, 1),

(21, 'Xbox Series S',
 'Xbox Series S is the smallest Xbox ever — an all-digital next-gen console at an accessible price. Supports up to 120fps gaming and is the perfect Game Pass machine for casual and hardcore gamers alike.',
 29990.00, 'console', 'Microsoft',
 'https://i.imgur.com/rp4Fk9X.png',
 '{"Storage": "512GB Custom SSD", "Resolution": "Up to 1440p at 120fps", "Processor": "Custom AMD Zen 2 (3.6 GHz)", "GPU": "4 TFLOPS RDNA 2", "Audio": "Dolby Atmos, DTS:X", "Connectivity": "WiFi 5, Ethernet, HDMI 2.1", "Type": "Home Console"}',
 4.4, 28, 0),

-- ===========================================================================================
-- CONSOLES — NINTENDO
-- ===========================================================================================

(22, 'Nintendo Switch OLED',
 'The Nintendo Switch OLED features a vibrant 7-inch OLED screen with vivid colors, a wide adjustable stand, enhanced audio speakers, and 64GB internal storage. Play iconic titles at home on TV or on the go.',
 27999.00, 'console', 'Nintendo',
 'https://i.imgur.com/FqJNLWy.png',
 '{"Storage": "64GB + microSD (up to 2TB)", "Display": "7 inch OLED (1280x720)", "Battery": "4.5 - 9 hours", "Modes": "TV, Tabletop, Handheld", "Audio": "Enhanced stereo speakers", "Connectivity": "WiFi, Bluetooth 4.1, USB-C", "Type": "Hybrid Console"}',
 4.7, 22, 1),

(23, 'Nintendo Switch Lite',
 'Dedicated handheld gaming at its finest. The Switch Lite is lighter, smaller, and designed exclusively for handheld play. Compatible with all Switch games that support handheld mode at an affordable price.',
 19999.00, 'console', 'Nintendo',
 'https://i.imgur.com/r7xT4JY.png',
 '{"Storage": "32GB + microSD (up to 2TB)", "Display": "5.5 inch LCD (1280x720)", "Battery": "3 - 7 hours", "Weight": "275g", "Connectivity": "WiFi, Bluetooth 4.1", "Colors": "Coral, Yellow, Gray, Turquoise", "Type": "Handheld Console"}',
 4.4, 35, 0),

-- ===========================================================================================
-- CONSOLES — HANDHELDS & PORTABLE PC GAMING
-- ===========================================================================================

(24, 'Sony PSP 3000 (Collector Edition)',
 'The legendary PlayStation Portable that started the handheld gaming revolution. This collector edition PSP 3000 features the enhanced LCD with anti-reflective technology and access to the massive PSP game library.',
 8999.00, 'console', 'Sony',
 'https://i.imgur.com/JmQ5X7d.png',
 '{"Display": "4.3 inch LCD (480x272)", "Storage": "Memory Stick PRO Duo", "Battery": "3-6 hours", "Media": "UMD Disc + Digital", "Connectivity": "WiFi, USB 2.0", "Weight": "189g", "Type": "Handheld Console (Retro)"}',
 4.2, 12, 0),

(25, 'Steam Deck OLED 1TB',
 'Valve Steam Deck OLED brings your entire Steam library to a stunning HDR OLED handheld. With 90Hz refresh rate, 1000 nits peak brightness, improved battery and WiFi 6E, PC gaming goes truly portable.',
 51999.00, 'console', 'Valve',
 'https://i.imgur.com/Nh8XFYQ.png',
 '{"Processor": "AMD APU (Zen 2 + RDNA 2)", "RAM": "16GB LPDDR5 6400MHz", "Storage": "1TB NVMe SSD", "Display": "7.4 inch HDR OLED 90Hz (1280x800)", "Battery": "50Wh (3-12 hours)", "Connectivity": "WiFi 6E, Bluetooth 5.3", "OS": "SteamOS 3.0 (Linux)", "Type": "Handheld Gaming PC"}',
 4.8, 12, 1),

(26, 'ASUS ROG Ally X',
 'The ROG Ally X is a Windows-powered handheld gaming beast. With AMD Ryzen Z1 Extreme, 24GB RAM, doubled 80Wh battery, and access to every PC game store, it is the most versatile handheld available.',
 69999.00, 'console', 'ASUS',
 'https://i.imgur.com/VB2qhzN.png',
 '{"Processor": "AMD Ryzen Z1 Extreme (8 cores)", "RAM": "24GB LPDDR5X 7500MHz", "Storage": "1TB PCIe Gen4 NVMe SSD", "Display": "7 inch FHD 120Hz IPS", "Battery": "80Wh (2-7 hours)", "Connectivity": "WiFi 6E, Bluetooth 5.2", "OS": "Windows 11", "Type": "Handheld Gaming PC"}',
 4.7, 10, 1),

(27, 'Lenovo Legion Go',
 'Legion Go features detachable controllers and an 8.8 inch QHD+ display — the largest on any handheld. Switch to FPS mode by detaching a controller and using it as a mouse. Truly innovative gaming.',
 59999.00, 'console', 'Lenovo',
 'https://i.imgur.com/cW8RFXM.png',
 '{"Processor": "AMD Ryzen Z1 Extreme (8 cores)", "RAM": "16GB LPDDR5X 7500MHz", "Storage": "512GB PCIe Gen4 NVMe SSD", "Display": "8.8 inch QHD+ 144Hz IPS (2560x1600)", "Battery": "49.2Wh", "Controllers": "Detachable with FPS Mode", "OS": "Windows 11", "Type": "Handheld Gaming PC"}',
 4.4, 11, 0),

(28, 'Steam Deck LCD 256GB',
 'The original Steam Deck at an incredible value. Play your entire PC game library anywhere with the custom AMD APU and 7-inch LCD. The entry point to portable PC gaming.',
 34999.00, 'console', 'Valve',
 'https://i.imgur.com/4QxT6mN.png',
 '{"Processor": "AMD APU (Zen 2 + RDNA 2)", "RAM": "16GB LPDDR5 5500MHz", "Storage": "256GB NVMe SSD", "Display": "7 inch IPS LCD 60Hz (1280x800)", "Battery": "40Wh (2-8 hours)", "Connectivity": "WiFi 5, Bluetooth 5.0", "OS": "SteamOS 3.0 (Linux)", "Type": "Handheld Gaming PC"}',
 4.5, 18, 0),

(29, 'Nintendo 2DS XL',
 'The Nintendo 2DS XL is a lightweight and affordable entry into the massive 3DS game library with over 1000 titles. Play thousands of classic and modern Nintendo games without the 3D effect at a great price.',
 12999.00, 'console', 'Nintendo',
 'https://i.imgur.com/YhkDJPw.png',
 '{"Display": "Dual screens (4.88 inch top + 4.18 inch bottom)", "Storage": "4GB + microSD", "Weight": "260g", "Games": "3DS and DS compatible (1000+ titles)", "Connectivity": "WiFi, NFC (amiibo)", "Type": "Handheld Console"}',
 4.0, 10, 0),

(30, 'Sega Genesis Mini 2',
 'The Sega Genesis Mini 2 packs over 60 classic 16-bit titles including Sonic, Streets of Rage, Virtua Racing and more. Plug into your TV via HDMI and relive the golden age of gaming.',
 7999.00, 'console', 'Sega',
 'https://i.imgur.com/H6MZkLu.png',
 '{"Games": "60+ built-in classics", "Output": "HDMI 720p/480p", "Controllers": "1x USB controller included", "Save States": "4 slots per game", "Power": "USB-C powered", "Type": "Retro Mini Console"}',
 4.3, 8, 0);

-- ===========================================================================================
-- PRODUCT VARIANTS (Storage/Config Options with different prices)
-- ===========================================================================================

-- MacBook Air M2 variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(3, '8GB / 256GB SSD', 114900.00, 15, 1),
(3, '8GB / 512GB SSD', 134900.00, 10, 2),
(3, '16GB / 512GB SSD', 154900.00, 8, 3),
(3, '24GB / 1TB SSD', 184900.00, 4, 4);

-- PS5 Slim variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(17, 'Digital Edition (1TB)', 44990.00, 20, 1),
(17, 'Disc Edition (1TB)', 54990.00, 15, 2),
(17, 'Disc + Extra Controller', 59990.00, 8, 3);

-- PS5 Pro variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(18, '2TB Standard', 59990.00, 8, 1),
(18, '2TB + Extra Controller', 66490.00, 5, 2);

-- Xbox Series X variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(20, '1TB Standard', 49990.00, 16, 1),
(20, '2TB Galaxy Black Special Edition', 59990.00, 6, 2);

-- Xbox Series S variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(21, '512GB (Robot White)', 29990.00, 28, 1),
(21, '1TB (Carbon Black)', 34990.00, 12, 2);

-- Nintendo Switch OLED variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(22, 'White Joy-Con', 27999.00, 22, 1),
(22, 'Neon Red/Blue Joy-Con', 27999.00, 18, 2),
(22, 'Pokemon Scarlet/Violet Edition', 29999.00, 5, 3),
(22, 'Zelda Edition', 31999.00, 3, 4);

-- Steam Deck OLED variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(25, '512GB OLED', 44999.00, 15, 1),
(25, '1TB OLED', 51999.00, 12, 2),
(25, '1TB OLED Limited Edition', 57999.00, 5, 3);

-- ROG Ally X variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(26, 'Z1 Extreme / 512GB', 49999.00, 14, 1),
(26, 'Z1 Extreme / 1TB (Ally X)', 69999.00, 10, 2);

-- ROG Strix G16 variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(9, 'RTX 4060 / 16GB / 512GB', 109990.00, 15, 1),
(9, 'RTX 4070 / 32GB / 1TB', 134990.00, 12, 2),
(9, 'RTX 4080 / 32GB / 1TB', 169990.00, 5, 3);

-- Dell Alienware variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(13, 'RTX 4070 / 32GB / 1TB', 219990.00, 6, 1),
(13, 'RTX 4080 / 64GB / 2TB', 269990.00, 4, 2),
(13, 'RTX 4090 / 64GB / 4TB', 299990.00, 2, 3);

-- HP Pavilion 15 variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(1, 'i5 / 8GB / 256GB', 44990.00, 30, 1),
(1, 'i5 / 16GB / 512GB', 54990.00, 25, 2),
(1, 'i7 / 16GB / 512GB', 64990.00, 10, 3);

-- Nintendo Switch Lite variants
INSERT INTO product_variants (product_id, variant_name, price, stock, sort_order) VALUES
(23, 'Coral', 19999.00, 12, 1),
(23, 'Turquoise', 19999.00, 10, 2),
(23, 'Yellow', 19999.00, 8, 3),
(23, 'Gray', 19999.00, 15, 4);
