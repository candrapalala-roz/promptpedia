-- Admin contoh (password: admin123, hanya untuk development lokal)
INSERT INTO users (username, email, password) VALUES
('admin', 'admin@promptpedia.test', '$2y$10$placeholder_akan_diganti_di_tahap_admin');

INSERT INTO categories (name, slug) VALUES
('Pemrograman', 'pemrograman'),
('Penulisan', 'penulisan'),
('Produktivitas', 'produktivitas');

INSERT INTO posts (category_id, author_id, title, slug, excerpt, content, status) VALUES
(1, 1, 'Cara Meminta ChatGPT Menjelaskan Kode', 'cara-meminta-chatgpt-menjelaskan-kode',
 'Template prompt agar AI menjelaskan kode dengan jelas.',
 '<p>Isi artikel contoh pertama.</p>', 'published'),
(2, 1, 'Prompt untuk Menulis Email Profesional', 'prompt-menulis-email-profesional',
 'Kumpulan prompt untuk email kerja yang sopan.',
 '<p>Isi artikel contoh kedua.</p>', 'published'),
(3, 1, '5 Prompt Produktivitas untuk Pelajar', 'lima-prompt-produktivitas-pelajar',
 'Atur jadwal belajar dengan bantuan AI.',
 '<p>Isi artikel contoh ketiga.</p>', 'published'),
(1, 1, 'Debugging Error PHP dengan Bantuan AI', 'debugging-error-php-dengan-ai',
 'Langkah meminta AI membantu menemukan bug.',
 '<p>Isi artikel contoh keempat.</p>', 'published');