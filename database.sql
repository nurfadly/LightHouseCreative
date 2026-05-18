-- =====================================================
-- Lighthouse Studio CMS — Database schema
-- =====================================================
-- Run this once on a fresh MySQL/MariaDB database to set
-- everything up. Default admin password is "admin123".
-- CHANGE IT immediately after first login (or edit the
-- hash below before importing).
-- =====================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- -----------------------------------------------------
-- Admins
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default user: admin / admin123  (hash generated with password_hash())
INSERT INTO admins (username, password_hash) VALUES
  ('admin', '$2y$10$WJxQ1JlV0fGzS/x5VbsB.eIu4SkDxq2v6mIQI4xH3aaC5O9ZAYNLi')
  ON DUPLICATE KEY UPDATE username = username;

-- -----------------------------------------------------
-- Categories (used to filter Work)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  slug VARCHAR(80) UNIQUE NOT NULL,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (name, slug, sort_order) VALUES
  ('Identity',  'identity',  1),
  ('Packaging', 'packaging', 2),
  ('Digital',   'digital',   3),
  ('Editorial', 'editorial', 4)
  ON DUPLICATE KEY UPDATE name = VALUES(name);

-- -----------------------------------------------------
-- Works (portfolio / case studies)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS works (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) UNIQUE NOT NULL,
  title VARCHAR(200) NOT NULL,
  tag VARCHAR(120) DEFAULT NULL,           -- e.g. "Identity · Packaging"
  excerpt TEXT,                            -- short blurb shown on cards
  year VARCHAR(20),
  client VARCHAR(200),
  industry VARCHAR(200),
  team_members VARCHAR(255),
  duration VARCHAR(100),
  services_text VARCHAR(255),              -- "Brand strategy, identity, packaging"
  brief TEXT,                              -- "The brief" narrative
  approach TEXT,                           -- "Our approach" narrative
  thumbnail VARCHAR(255) DEFAULT NULL,     -- uploaded image path
  hero_image VARCHAR(255) DEFAULT NULL,
  thumb_gradient VARCHAR(40) DEFAULT 'work-thumb-1', -- fallback gradient class
  featured TINYINT(1) DEFAULT 0,
  sort_order INT DEFAULT 0,
  status ENUM('draft','published') DEFAULT 'published',
  category_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Additional gallery images for a work
CREATE TABLE IF NOT EXISTS work_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  work_id INT NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  caption VARCHAR(255) DEFAULT NULL,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed example works
INSERT INTO works (slug, title, tag, excerpt, year, client, industry, team_members, duration, services_text, brief, approach, thumb_gradient, featured, sort_order, category_id) VALUES
  ('northwind-coffee',
   'Northwind Coffee',
   'Identity · Packaging',
   'A specialty roaster''s bold rebrand, from beans to bags.',
   '2025',
   'Northwind Coffee Co.',
   'Specialty coffee',
   'Maya, Daniel, Sofia, Theo',
   '12 weeks',
   'Brand strategy, identity, packaging, web',
   'Northwind had spent fifteen years quietly building one of the best roasteries on the West Coast. Their beans landed on every "best of" list — but the brand around them still looked like a 2009 startup dreamed up over a napkin. The team wanted to step into specialty retail with confidence: new bag system, new flagship cafe, new e-commerce site.',
   'We anchored the new identity in Northwind''s actual story — a family of coffee buyers who''d been traveling the same producer routes for two decades. That heritage became the brand''s center of gravity. A custom wordmark drawn from old shipping manifests pairs with a flexible system of "route marks" — minimalist symbols representing each origin region.',
   'work-thumb-1', 1, 1, 2),
  ('lumen-co',
   'Lumen & Co',
   'Strategy · Web',
   'Positioning and a new site for an emerging design-led studio.',
   '2025', 'Lumen & Co', 'Design studio', 'Maya, Sofia, Rafael', '8 weeks',
   'Strategy, web design, Webflow build',
   'A young studio with great work and a website that buried it. Lumen needed a positioning sharpening exercise and a site that actually showcased the portfolio.',
   'We led a positioning sprint to clarify what makes Lumen different, then rebuilt the site around case studies as the hero, not as the afterthought.',
   'work-thumb-2', 1, 2, 3),
  ('fieldnotes-quarterly',
   'Fieldnotes Quarterly',
   'Identity · Editorial',
   'An indie magazine reimagined for a new generation of readers.',
   '2024', 'Fieldnotes', 'Publishing', 'Daniel, Ines, Theo', '14 weeks',
   'Identity, editorial design, print production',
   'A beloved indie quarterly approaching its tenth anniversary wanted to evolve without losing what made it loved.',
   'We refined the wordmark, introduced a flexible cover system, and redesigned the editorial templates for both print and screen.',
   'work-thumb-3', 0, 3, 4),
  ('halcyon-skincare',
   'Halcyon Skincare',
   'Branding · Naming',
   'A modern wellness brand built on calm and clarity.',
   '2024', 'Halcyon', 'Beauty & wellness', 'Maya, Sofia, Theo', '10 weeks',
   'Naming, brand strategy, identity, packaging',
   'A founder with a strong product and no brand. Halcyon needed a name, a story, and a complete visual world.',
   'We worked through dozens of name candidates before landing on Halcyon — calm, classic, and easy to say in any market.',
   'work-thumb-4', 0, 4, 1),
  ('atlas-type',
   'Atlas/Type',
   'Identity · Digital',
   'A type foundry''s complete identity overhaul and storefront rebuild.',
   '2024', 'Atlas/Type Foundry', 'Type & typography', 'Daniel, Rafael', '11 weeks',
   'Identity, web, e-commerce',
   'A respected indie foundry with a website that didn''t do the typefaces justice.',
   'A new identity built around the foundry''s own type, plus a storefront that lets the fonts speak for themselves.',
   'work-thumb-5', 0, 5, 1),
  ('oakleaf-tea',
   'Oakleaf Tea Co.',
   'Packaging',
   'A single-origin tea brand built around quiet rituals.',
   '2023', 'Oakleaf Tea Co.', 'Tea & beverage', 'Maya, Theo', '9 weeks',
   'Packaging, brand identity',
   'A new tea brand with a clear point of view: small batches, single origin, no fuss.',
   'A pared-back packaging system with hand-lettered varietal names and uncoated stock that ages like a well-loved book.',
   'work-thumb-6', 0, 6, 2)
  ON DUPLICATE KEY UPDATE slug = slug;

-- -----------------------------------------------------
-- Team
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS team (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  role VARCHAR(200) NOT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  avatar_gradient VARCHAR(40) DEFAULT 'avatar-1',
  bio TEXT,
  sort_order INT DEFAULT 0,
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO team (name, role, avatar_gradient, sort_order) VALUES
  ('Maya Chen',      'Founder · Creative Director', 'avatar-1', 1),
  ('Daniel Park',    'Design Director',             'avatar-2', 2),
  ('Sofia Alvarez',  'Strategy Lead',               'avatar-3', 3),
  ('Theo Nakamura',  'Senior Designer',             'avatar-4', 4),
  ('Ines Martins',   'Writer · Verbal Identity',    'avatar-1', 5),
  ('Rafael Costa',   'Motion & Web',                'avatar-2', 6),
  ('Aisha Rahman',   'Producer',                    'avatar-3', 7),
  ('Leo Whitfield',  'Junior Designer',             'avatar-4', 8);

-- -----------------------------------------------------
-- Testimonials
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  quote TEXT NOT NULL,
  author_name VARCHAR(200) NOT NULL,
  author_role VARCHAR(200),
  work_id INT DEFAULT NULL,
  featured TINYINT(1) DEFAULT 1,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO testimonials (quote, author_name, author_role, featured, sort_order) VALUES
  ('Lighthouse didn''t just design our brand — they helped us understand who we are. The work has held up beautifully.',
   'Elena Brooks', 'CEO, Northwind Coffee', 1, 1),
  ('Sharp thinking, immaculate craft. They feel like an extension of our team, not an external agency.',
   'Marcus Lee', 'Founder, Lumen & Co', 1, 2),
  ('Every detail matters to them. Our new identity has transformed how customers perceive the brand.',
   'Priya Anand', 'Head of Marketing, Halcyon', 1, 3);

-- -----------------------------------------------------
-- Leads (contact form submissions)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  email VARCHAR(200) NOT NULL,
  company VARCHAR(200),
  budget VARCHAR(80),
  message TEXT NOT NULL,
  status ENUM('new','read','handled','archived') DEFAULT 'new',
  ip_address VARCHAR(64),
  user_agent VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
