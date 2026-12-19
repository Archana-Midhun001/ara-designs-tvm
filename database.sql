CREATE DATABASE IF NOT EXISTS `ara_designs_tvm`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ara_designs_tvm`;

CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `icon` VARCHAR(32) NOT NULL DEFAULT '💻',
  `title` VARCHAR(150) NOT NULL,
  `title_ml` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `description_ml` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `packages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `title_ml` VARCHAR(200) NOT NULL,
  `subtitle` VARCHAR(255) NOT NULL DEFAULT '',
  `subtitle_ml` VARCHAR(255) NOT NULL DEFAULT '',
  `price` VARCHAR(50) NOT NULL,
  `is_popular` TINYINT(1) NOT NULL DEFAULT 0,
  `features` TEXT NOT NULL,
  `features_ml` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `portfolio` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cat` ENUM('business', 'ecommerce', 'branding') NOT NULL DEFAULT 'business',
  `badge` VARCHAR(80) NOT NULL,
  `badge_ml` VARCHAR(120) NOT NULL,
  `loc` VARCHAR(150) NOT NULL DEFAULT 'Thiruvananthapuram',
  `loc_ml` VARCHAR(200) NOT NULL DEFAULT 'തിരുവനന്തപുരം',
  `title` VARCHAR(150) NOT NULL,
  `title_ml` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `description_ml` TEXT NOT NULL,
  `url` VARCHAR(255) NOT NULL DEFAULT '',
  `bg_color` VARCHAR(20) NOT NULL DEFAULT '#1B3B2B',
  `fg_color` VARCHAR(20) NOT NULL DEFAULT '#FFFFFF',
  `eyebrow` VARCHAR(120) NOT NULL DEFAULT 'TVM',
  `hero_text` VARCHAR(150) NOT NULL,
  `sub_text` VARCHAR(200) NOT NULL DEFAULT '',
  `cta_text` VARCHAR(120) NOT NULL DEFAULT '',
  `cta_bg` VARCHAR(20) NOT NULL DEFAULT '#C89D54',
  `cta_fg` VARCHAR(20) NOT NULL DEFAULT '#152A20',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `plan` VARCHAR(150) NOT NULL DEFAULT 'General',
  `message` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Services
INSERT INTO `services` (`icon`, `title`, `title_ml`, `description`, `description_ml`) VALUES
('💻', 'Website Design', 'വെബ്സൈറ്റ് ഡിസൈൻ', 'Clean, mobile-friendly business websites, portfolios, and online catalogs built for fast loading and easy WhatsApp inquiries.', 'വേഗത്തിൽ ലോഡ് ചെയ്യുന്നതും വാട്സ്ആപ്പ് അന്വേഷണങ്ങൾക്ക് എളുപ്പമുള്ളതുമായ ബിസിനസ് വെബ്സൈറ്റുകളും പോർട്ട്ഫോളിയോകളും.'),
('🛡️', 'Branding & Logo Design', 'ബ്രാൻഡിംഗും ലോഗോ ഡിസൈനും', 'Timeless, solid vector logos, refined color palettes, and typography pairings that give your brand instant recognition.', 'നിങ്ങളുടെ ബ്രാൻഡിന് വേറിട്ടൊരു മുഖം നൽകുന്ന മിനിമലിസ്റ്റ് ലോഗോകളും കളർ പാലറ്റുകളും.'),
('🖼️', 'Social Media & Graphics', 'സോഷ്യൽ മീഡിയ & ഗ്രാഫിക്സ്', 'Eye-catching Instagram posts, launch posters, WhatsApp status flyers, and digital banners designed to convert local audiences.', 'ആളുകളെ ആകർഷിക്കുന്ന ഇൻസ്റ്റാഗ്രാം പോസ്റ്റുകൾ, ലോഞ്ച് പോസ്റ്ററുകൾ, വാട്സ്ആപ്പ് ഫ്ലയറുകൾ എന്നിവ.');

-- Seed Packages
INSERT INTO `packages` (`title`, `title_ml`, `subtitle`, `subtitle_ml`, `price`, `is_popular`, `features`, `features_ml`) VALUES
('Starter Site', 'സ്റ്റാർട്ടർ സൈറ്റ്', 'Single-page portfolio or shop intro', 'സിംഗിൾ-പേജ് പോർട്ട്ഫോളിയോ അല്ലെങ്കിൽ ഷോപ്പ് സൈറ്റ്', '₹4,999', 0,
 'Mobile-first single-page layout
Direct WhatsApp chat button
Contact details & Google Map
Delivery in 4–5 days',
 'മൊബൈൽ-ഫ്രണ്ട്‌ലി സിംഗിൾ-പേജ് ലേഔട്ട്
വാട്സ്ആപ്പ് ചാറ്റ് ബട്ടൺ
കോൺടാക്ട് വിവരങ്ങളും ഗൂഗിൾ മാപ്പും
4–5 ദിവസത്തിനുള്ളിൽ ഡെലിവറി'),
('Business Website', 'ബിസിനസ് വെബ്സൈറ്റ്', 'Growing clinics, boutiques & services', 'ക്ലിനിക്കുകൾ, ബോട്ടീക്കുകൾ, സർവീസുകൾ എന്നിവയ്ക്ക്', '₹8,999', 1,
 'Custom multi-page design (up to 5 pages)
Portfolio / Services showcase
Inquiry form & WhatsApp integration
Basic SEO & fast optimization',
 '5 പേജുകൾ വരെയുള്ള മൾട്ടി-പേജ് ഡിസൈൻ
പോർട്ട്ഫോളിയോ / സർവീസസ് സെക്ഷൻ
എൻക്വയറി ഫോമും വാട്സ്ആപ്പും
ബേസിക് SEO & സ്പീഡ് ഒപ്റ്റിമൈസേഷൻ'),
('Brand + Web Combo', 'ബ്രാൻഡ് + വെബ് കോംബോ', 'Complete launch kit for new brands', 'പുതിയ ബ്രാൻഡുകൾക്കുള്ള സമ്പൂർണ്ണ ലോഞ്ച് കിറ്റ്', '₹12,999', 0,
 'Minimalist logo & brand color palette
Multi-page responsive website
5 social media launch creatives
Priority support via WhatsApp',
 'മിനിമലിസ്റ്റ് ലോഗോ & കളർ പാലറ്റ്
മൾട്ടി-പേജ് റെസ്പോൺസീവ് വെബ്സൈറ്റ്
5 സോഷ്യൽ മീഡിയ ലോഞ്ച് പോസ്റ്ററുകൾ
വാട്സ്ആപ്പ് വഴി മുൻഗണനാ പിന്തുണ');

-- Seed Portfolio
INSERT INTO `portfolio` (`cat`, `badge`, `badge_ml`, `loc`, `loc_ml`, `title`, `title_ml`, `description`, `description_ml`, `url`, `bg_color`, `fg_color`, `eyebrow`, `hero_text`, `sub_text`, `cta_text`, `cta_bg`, `cta_fg`) VALUES
('ecommerce', 'E-Commerce', 'ഇ-കൊമേഴ്സ്', 'Kowdiar, TVM', 'കവടിയാർ, തിരുവനന്തപുരം', 'Mayil Kasavu Boutique', 'മയിൽ കസവ് ബോട്ടീക്ക്', 'Mobile-first online saree store with WhatsApp order flow, lookbook galleries, and curated festive collections.', 'വാട്സ്ആപ്പ് ഓർഡർ സൗകര്യത്തോടുകൂടിയ മൊബൈൽ-ഫ്രണ്ട്‌ലി ഓൺലൈൻ സാരി സ്റ്റോറും ഗാലറിയും.', 'mayilboutique.in', '#F4EFE4', '#1B3B2B', 'Kowdiar • TVM', 'Mayil Kasavu', 'Handloom Sarees & Bridal Wear', 'Shop Collection →', '#1B3B2B', '#FFFFFF'),
('ecommerce', 'E-Commerce', 'ഇ-കൊമേഴ്സ്', 'Kazhakoottam', 'കഴക്കൂട്ടം', 'Crumb & Cocoa Bakery', 'ക്രംബ് & കൊക്കോ ബേക്കറി', 'Warm, appetizing menu catalog allowing customers to pick flavors, weights, and send instant custom cake orders.', 'കേക്കുകളുടെ ഫ്ലേവറും തൂക്കവും തിരഞ്ഞെടുത്ത് വാട്സ്ആപ്പിലൂടെ നേരിട്ട് ഓർഡർ ചെയ്യാവുന്ന മെനു കാറ്റലോഗ്.', 'crumbandcocoa.in', '#F7E7DA', '#3A231B', 'Freshly Baked Daily', 'Crumb & Cocoa', 'Custom Cakes • Kazhakoottam', 'Order on WhatsApp', '#1B1B1B', '#FFFFFF'),
('business', 'Business Site', 'ബിസിനസ് സൈറ്റ്', 'Pattom, TVM', 'പട്ടം, തിരുവനന്തപുരം', 'Niramaya Wellness Clinic', 'നിരാമയ വെൽനസ് ക്ലിനിക്ക്', 'Calm, trustworthy multi-page clinic site featuring therapy packages, doctor profiles, and Google Map integration.', 'ചികിത്സാ പാക്കേജുകൾ, ഡോക്ടർമാരുടെ വിവരങ്ങൾ, ഗൂഗിൾ മാപ്പ് എന്നിവ ഉൾപ്പെടുത്തിയ ക്ലിനിക്ക് വെബ്സൈറ്റ്.', 'niramayaayurveda.com', '#1B3B2B', '#FFFFFF', 'Traditional Healing', 'Niramaya Ayurveda', 'Holistic Care • Pattom', 'Book Consultation', '#C89D54', '#152A20');
