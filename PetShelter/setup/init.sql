
/* Creation of the user & BBD and grant all privileges to petshelter*/

CREATE USER 'admin'@'%' IDENTIFIED BY 'admin';
GRANT SELECT, INSERT, UPDATE, DELETE ON petshelter.* TO 'admin'@'%';
FLUSH PRIVILEGES;


/* Create tablas*/

USE petshelter;


CREATE TABLE user (
    id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    nickname VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL

);

CREATE TABLE pet (
    id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    specie VARCHAR(255) NOT NULL,
    race VARCHAR(255) NOT NULL,
    age INT NOT NULL,
    ageType VARCHAR(255) NOT NULL,
    state ENUM('adoptado', 'no_adoptado', 'acogida') NOT NULL

);

CREATE TABLE foster_care (
    id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    dateInit DATE NOT NULL,
    dateEnd DATE NOT NULL,
    petId INT,
    FOREIGN KEY (petId) REFERENCES pet(id) ON DELETE CASCADE

);


/*********TABLE POBLATION********/

INSERT INTO user(name, nickname, password) VALUES
('antonio', 'antonio_23', '$2a$12$8hS.Xlo2CDeX7yjHlAPJ3eeyXWUH4fN4Z9758Ez4v/h4gG2LFMvly'),
('paco', 'paco_123', '$2a$12$rsKJHNpgtAx.xdpZ13eIfuwbUxb9lLCB2pmSAFGZ8CGNSariM3y.C'),
('coral', 'coral_16', '$2a$12$xMVQf2kTnXTrRKpld0hOYO5OcDe/k9Q9LDLpmXO24t7hm6eZcmz7W');

INSERT INTO pet(name, specie, race, age, ageType, state) VALUES
('Rocky', 'perro', 'doverman', 2, "anio", "adoptado"),
('Coco', 'perro', 'bichon maltes', 4, "mes", "acogida"),
('Micho', 'gato', 'Gato siames', 2, "mes" ,"no_adoptado"),
('Luca', 'gato', 'Burmes', 6, "dia", "acogida"),
('Dobby', 'gato', 'gato siames', 2, "anio", "acogida");


INSERT INTO foster_care(dateInit, dateEnd, petId) VALUES
('2024-02-23', '2024-12-30', 2),
('2025-06-23', '2026-07-10', 4),
('2024-02-23', '2025-12-30', 5);
