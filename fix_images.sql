-- =====================================================
-- NexGen Gaming Store - Image URL Fix
-- Update all products with reliable, working image URLs
-- =====================================================

USE nexgen_store;

-- NORMAL LAPTOPS
UPDATE products SET image = 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&h=400&fit=crop' WHERE id = 1;
UPDATE products SET image = 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600&h=400&fit=crop' WHERE id = 2;
UPDATE products SET image = 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&h=400&fit=crop' WHERE id = 3;
UPDATE products SET image = 'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=600&h=400&fit=crop' WHERE id = 4;
UPDATE products SET image = 'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=600&h=400&fit=crop' WHERE id = 5;
UPDATE products SET image = 'https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?w=600&h=400&fit=crop' WHERE id = 6;
UPDATE products SET image = 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=600&h=400&fit=crop' WHERE id = 7;
UPDATE products SET image = 'https://images.unsplash.com/photo-1587614382346-4ec70e388b28?w=600&h=400&fit=crop' WHERE id = 8;

-- GAMING LAPTOPS
UPDATE products SET image = 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=600&h=400&fit=crop' WHERE id = 9;
UPDATE products SET image = 'https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?w=600&h=400&fit=crop' WHERE id = 10;
UPDATE products SET image = 'https://images.unsplash.com/photo-1618424181497-157f25b6ddd5?w=600&h=400&fit=crop' WHERE id = 11;
UPDATE products SET image = 'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?w=600&h=400&fit=crop' WHERE id = 12;
UPDATE products SET image = 'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=600&h=400&fit=crop' WHERE id = 13;
UPDATE products SET image = 'https://images.unsplash.com/photo-1595675024853-0f3ec9098ac7?w=600&h=400&fit=crop' WHERE id = 14;
UPDATE products SET image = 'https://images.unsplash.com/photo-1624823183493-ed5832f48f18?w=600&h=400&fit=crop' WHERE id = 15;
UPDATE products SET image = 'https://images.unsplash.com/photo-1627281795244-0f18f76588af?w=600&h=400&fit=crop' WHERE id = 16;

-- CONSOLES — PlayStation
UPDATE products SET image = 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=600&h=400&fit=crop' WHERE id = 17;
UPDATE products SET image = 'https://images.unsplash.com/photo-1622297845775-5ff3fef71d13?w=600&h=400&fit=crop' WHERE id = 18;
UPDATE products SET image = 'https://images.unsplash.com/photo-1605901309584-818e25960a8f?w=600&h=400&fit=crop' WHERE id = 19;

-- CONSOLES — Xbox
UPDATE products SET image = 'https://images.unsplash.com/photo-1621259182978-fbf93132d53d?w=600&h=400&fit=crop' WHERE id = 20;
UPDATE products SET image = 'https://images.unsplash.com/photo-1612287230202-1ff1d85d1bdf?w=600&h=400&fit=crop' WHERE id = 21;

-- CONSOLES — Nintendo
UPDATE products SET image = 'https://images.unsplash.com/photo-1578303512597-81e6cc155b3e?w=600&h=400&fit=crop' WHERE id = 22;
UPDATE products SET image = 'https://images.unsplash.com/photo-1569059877882-f8fd03bc2c42?w=600&h=400&fit=crop' WHERE id = 23;

-- Handhelds
UPDATE products SET image = 'https://images.unsplash.com/photo-1531525645387-7f14be1bdbbd?w=600&h=400&fit=crop' WHERE id = 24;
UPDATE products SET image = 'https://images.unsplash.com/photo-1640955014216-75201056c829?w=600&h=400&fit=crop' WHERE id = 25;
UPDATE products SET image = 'https://images.unsplash.com/photo-1662286844552-81c1e668e162?w=600&h=400&fit=crop' WHERE id = 26;
UPDATE products SET image = 'https://images.unsplash.com/photo-1585620385456-4a0a5e906fa1?w=600&h=400&fit=crop' WHERE id = 27;
UPDATE products SET image = 'https://images.unsplash.com/photo-1640955014216-75201056c829?w=600&h=400&fit=crop' WHERE id = 28;
UPDATE products SET image = 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?w=600&h=400&fit=crop' WHERE id = 29;
UPDATE products SET image = 'https://images.unsplash.com/photo-1551103782-8ab07afd45c1?w=600&h=400&fit=crop' WHERE id = 30;
