SET FOREIGN_KEY_CHECKS=0;

DROP DATABASE IF EXISTS techflow;
CREATE DATABASE techflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techflow;

-- Table participants
CREATE TABLE participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    metier VARCHAR(100) NOT NULL,
    tel VARCHAR(20) DEFAULT NULL,
    date_inscription DATE DEFAULT NULL,
    statut ENUM('actif','inactif') DEFAULT 'actif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table events
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(255),
    event_date DATETIME,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES participants(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


SET FOREIGN_KEY_CHECKS=1;

-- Exemples d'insertion
INSERT INTO participants (name, email, metier) VALUES
('Alice', 'alice@example.com', 'Citoyen'),
('Bob', 'bob@example.com', 'Technicien');

INSERT INTO events (title, description, location, event_date, created_by) VALUES
('Nettoyage du quartier', 'Événement de nettoyage communautaire', 'Place du Marché', '2025-01-10 10:00:00', 1),
('Atelier sécurité routière', 'Sensibilisation à la sécurité routière', 'Salle municipale', '2025-01-15 14:00:00', 2);
