CREATE TABLE site_instances (
 id INT AUTO_INCREMENT PRIMARY KEY,
 instance_key VARCHAR(100),
 instance_name VARCHAR(150),
 mode ENUM('prefix','domain') DEFAULT 'prefix',
 domain_name VARCHAR(255),
 url_prefix VARCHAR(100),
 theme VARCHAR(50) DEFAULT 'dark',
 status TINYINT DEFAULT 1
);

CREATE TABLE page_content (
 id INT AUTO_INCREMENT PRIMARY KEY,
 instance_key VARCHAR(100),
 page_slug VARCHAR(150),
 section_key VARCHAR(150),
 title TEXT,
 description LONGTEXT,
 button_text VARCHAR(255)
);

CREATE TABLE seo_pages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 instance_key VARCHAR(100),
 page_slug VARCHAR(150),
 meta_title VARCHAR(255),
 meta_description TEXT,
 schema_json LONGTEXT
);

CREATE TABLE global_settings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 instance_key VARCHAR(100),
 setting_key VARCHAR(150),
 setting_value LONGTEXT
);

CREATE TABLE blogs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 instance_key VARCHAR(100),
 blog_slug VARCHAR(255),
 title VARCHAR(255),
 description LONGTEXT,
 meta_title VARCHAR(255),
 meta_description TEXT
);
