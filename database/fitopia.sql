-- database/fitopia.sql
-- SQL schema for Fitopia events module.

CREATE DATABASE IF NOT EXISTS fitopia CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE fitopia;

CREATE TABLE IF NOT EXISTS events (
    id_event INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    date_event DATE NOT NULL,
    lieu VARCHAR(150) NOT NULL,
    capacite INT NOT NULL,
    type_event VARCHAR(100) NOT NULL,
    image_event VARCHAR(255) NULL,
    prix_event DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS participation (
    id_participation INT AUTO_INCREMENT PRIMARY KEY,
    id_event INT NOT NULL,
    nom_participant VARCHAR(150) NOT NULL,
    email_participant VARCHAR(150) NOT NULL,
    date_inscription DATETIME NOT NULL,
    CONSTRAINT fk_participation_event
        FOREIGN KEY (id_event) REFERENCES events(id_event)
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO events (titre, description, date_event, lieu, capacite, type_event, image_event, prix_event, created_at) VALUES
('Yoga Sunrise', 'Session de yoga au lever du soleil pour démarrer la journée en douceur.', '2026-03-10', 'Parc Central', 20, 'Yoga', 'yoga.jpg', 15.00, NOW()),
('Atelier Nutrition', 'Workshop sur la nutrition sportive et les bonnes pratiques alimentaires.', '2026-03-15', 'Salle Fitopia', 30, 'Nutrition', 'nutrition.jpg', 0.00, NOW()),
('Challenge Cardio', 'Challenge collectif pour booster le cardio et l\'endurance.', '2026-04-02', 'Studio Fitopia', 25, 'Sport', 'cardio.jpg', 25.00, NOW());
