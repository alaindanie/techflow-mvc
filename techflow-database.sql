SET FOREIGN_KEY_CHECKS=0;
DROP DATABASE IF EXISTS techflow;
CREATE DATABASE techflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techflow;

-- Table des utilisateurs
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('citoyen', 'agent', 'admin') DEFAULT 'citoyen',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des catégories
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    color VARCHAR(7) DEFAULT '#3b82f6',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des problèmes
CREATE TABLE problems (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    category_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category_name VARCHAR(100), -- Added to store category as text
    user_name VARCHAR(100), -- Added to store user name as text
    custom_date DATE, -- Added to store a custom date
    location VARCHAR(255) NOT NULL,
     status ENUM('signalé', 'en attente', 'en cours', 'résolu', 'fermé') DEFAULT 'signalé',
    image_url VARCHAR(500),
    upvotes INT DEFAULT 0,
    downvotes INT DEFAULT 0,
    is_public BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Table des commentaires
CREATE TABLE comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    problem_id INT,
    user_id INT,
    content TEXT NOT NULL,
    is_public BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (problem_id) REFERENCES problems(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table des votes
CREATE TABLE votes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    problem_id INT,
    user_id INT,
    type ENUM('upvote', 'downvote') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_vote (problem_id, user_id),
    FOREIGN KEY (problem_id) REFERENCES problems(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table des interventions
CREATE TABLE interventions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    problem_id INT,
    agent_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    status ENUM('planifiée', 'en cours', 'terminée', 'annulée') DEFAULT 'planifiée',
    scheduled_date DATETIME,
    start_date DATETIME,
    end_date DATETIME,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (problem_id) REFERENCES problems(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insertion des données initiales
INSERT INTO categories (name, description, icon, color) VALUES 
('Poubelles & Propreté', 'Problèmes de collecte des déchets et propreté', '🗑️', '#10b981'),
('Routes & Trottoirs', 'Nids-de-poule, revêtement dégradé', '🛣️', '#f59e0b'),
('Éclairage Public', 'Lampadaires défectueux', '💡', '#fbbf24'),
('Espaces Verts', 'Entretien des parcs et arbres', '🌳', '#22c55e'),
('Eau & Assainissement', 'Fuites d eau, égouts bouchés', '💧', '#0ea5e9'),
('Sécurité', 'Problèmes de sécurité publique', '👮', '#ef4444');

-- Utilisateurs initiaux (mot de passe: password)
INSERT INTO users (name, email, password, role) VALUES 
('Admin TechFlow', 'admin@techflow.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Agent Propreté', 'agent@techflow.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent'),
('Marie Citizen', 'citizen@techflow.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'citoyen');

-- Problèmes initiaux
INSERT INTO problems (user_id, category_id, title, description, location, urgency, status, image_url) VALUES 
(3, 1, 'Poubelles débordantes', 'Les poubelles débordent depuis 3 jours', 'Rue de la République', 'moyen', 'en cours', 'https://images.unsplash.com/photo-1621451537084-482c73073a0f'),
(3, 2, 'Nid-de-poule dangereux', 'Gros nid-de-poule sur la route', 'Avenue des Tilleuls', 'élevé', 'en attente', 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91'),
(3, 3, 'Lampadaire cassé', 'Lampadaire ne fonctionne plus', 'Place du Marché', 'moyen', 'résolu', 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b');

-- Interventions
INSERT INTO interventions (problem_id, agent_id, title, description, status) VALUES
(1, 2, 'Nettoyage urgent', 'Intervention de nettoyage programmée', 'en cours'),
(3, 2, 'Réparation éclairage', 'Remplacement du lampadaire', 'terminée');

-- Table des événements
CREATE TABLE events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(255),
    event_date DATETIME,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Table des participants aux événements
CREATE TABLE event_participants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT,
    user_id INT,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_participant (event_id, user_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insertion des données initiales pour les événements
INSERT INTO events (title, description, location, event_date, created_by) VALUES
('Nettoyage du quartier', 'Événement de nettoyage communautaire', 'Place du Marché', '2024-12-01 10:00:00', 2),
('Atelier sécurité routière', 'Sensibilisation à la sécurité routière', 'Salle municipale', '2024-12-15 14:00:00', 2);

-- Insertion des participants initiaux
INSERT INTO event_participants (event_id, user_id) VALUES
(1, 3),
(2, 3);

-- Ajout d'inscriptions de démonstration (événement 1) : évite les doublons
INSERT IGNORE INTO event_participants (event_id, user_id, registered_at) VALUES
    (1, 1, NOW()),
    (1, 2, NOW()),
    (1, 3, NOW());

SET FOREIGN_KEY_CHECKS=1;
