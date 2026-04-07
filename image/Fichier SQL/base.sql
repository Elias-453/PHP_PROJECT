USE php_project;

CREATE TABLE utilisateur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  nom VARCHAR(100),
  prenom VARCHAR(100),
  email VARCHAR(191) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE film (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(191),
  director VARCHAR(255),
  actors TEXT,
  price DECIMAL(10,2),
  category VARCHAR(100),
  image VARCHAR(255),
  description TEXT
);

CREATE TABLE carte (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  movie_id INT
);

CREATE TABLE historique_panier_achat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  movie_id INT,
  purchased_at DATETIME
);