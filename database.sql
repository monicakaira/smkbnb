CREATE DATABASE IF NOT EXISTS smk_bnb
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE smk_bnb;

CREATE TABLE IF NOT EXISTS school_profile (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  school_name VARCHAR(160) NOT NULL,
  location VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  about_primary TEXT NOT NULL,
  about_secondary TEXT NOT NULL,
  map_query VARCHAR(255) NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS school_features (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  icon VARCHAR(16) NOT NULL,
  title VARCHAR(120) NOT NULL UNIQUE,
  description TEXT NOT NULL,
  sort_order TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(254) NOT NULL,
  subject VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('new', 'read') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_contact_messages_created_at (created_at)
) ENGINE=InnoDB;

INSERT INTO school_profile (
  id, school_name, location, description, about_primary, about_secondary, map_query
) VALUES (
  1,
  'SMK Bangun Nusa Bangsa',
  'Karadenan · Bogor',
  'Selamat datang di SMK Bangun Nusa Bangsa, Karadenan. Tempat belajar untuk membangun keterampilan, karakter, dan keberanian meraih masa depan.',
  'SMK Bangun Nusa Bangsa hadir di Karadenan, Bogor sebagai ruang bagi generasi muda untuk terus belajar dan mempersiapkan diri menghadapi dunia yang terus berubah.',
  'Kami percaya pendidikan kejuruan yang kuat tumbuh dari perpaduan pengetahuan, pengalaman praktik, karakter baik, dan semangat untuk terus berkembang.',
  'SMK Bangun Nusa Bangsa Karadenan'
)
ON DUPLICATE KEY UPDATE id = id;

INSERT INTO school_features (icon, title, description, sort_order) VALUES
  ('⌘', 'Keterampilan nyata', 'Menghubungkan proses belajar dengan keterampilan yang berguna untuk menghadapi tantangan masa depan.', 1),
  ('✳', 'Karakter bertumbuh', 'Menumbuhkan rasa tanggung jawab, rasa ingin tahu, dan keyakinan untuk terus mengembangkan diri.', 2),
  ('⤴', 'Berani berkarya', 'Mendorong kreativitas dan kolaborasi agar ide baik dapat berkembang menjadi karya yang bermanfaat.', 3)
ON DUPLICATE KEY UPDATE id = id;
