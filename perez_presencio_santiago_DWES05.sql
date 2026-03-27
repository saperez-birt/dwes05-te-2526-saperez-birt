DROP DATABASE IF EXISTS plataforma_videojuegos;

CREATE DATABASE plataforma_videojuegos 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci; /* character set propuesto por la IA */

USE plataforma_videojuegos;

CREATE TABLE videojuegos (
    id_videojuego INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT,
    estudio VARCHAR(100),
    editora VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE generos (
    id_genero INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) UNIQUE NOT NULL,
    descripcion TEXT,
    icono VARCHAR(255)
);

/* Se modifica la tabla de relación para que podamos realizar operaciones mas avanzadas con ella,
ya que antes estaba demasiado simple y podia aportar mas información */
CREATE TABLE generos_videojuegos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_videojuego INT NOT NULL,
    id_genero INT NOT NULL,
    es_principal BOOLEAN DEFAULT FALSE,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY (id_videojuego, id_genero),
    FOREIGN KEY (id_videojuego) REFERENCES videojuegos(id_videojuego) ON DELETE CASCADE,
    FOREIGN KEY (id_genero) REFERENCES generos(id_genero) ON DELETE CASCADE
);

INSERT INTO generos (nombre, descripcion, icono) VALUES
('RPG', 'Juego de rol con progresión de personajes y narrativa profunda', 'rpg.png'),
('Acción', 'Juegos centrados en combate y reflejos rápidos', 'accion.png'),
('Aventura', 'Exploración e historia como elementos principales', 'aventura.png'),
('Shooter', 'Juegos de disparos en primera o tercera persona', 'shooter.png'),
('Estrategia', 'Planificación táctica y gestión de recursos', 'estrategia.png'),
('Mundo Abierto', 'Exploración libre en grandes mapas', 'mundo_abierto.png'),
('Supervivencia', 'Gestión de recursos para sobrevivir', 'supervivencia.png'),
('Terror', 'Experiencia enfocada en el miedo y la tensión', 'terror.png'),
('Deportes', 'Simulación deportiva', 'deportes.png'),
('Indie', 'Desarrollado por estudios independientes', 'indie.png');


INSERT INTO videojuegos (titulo, descripcion, estudio, editora) VALUES
('Grand Theft Auto VI', 'Nueva entrega de mundo abierto ambientada en Vice City con historia expansiva.', 'Rockstar Games', 'Rockstar Games'),
('The Elder Scrolls VI', 'RPG de fantasía con mundo abierto masivo y narrativa profunda.', 'Bethesda Game Studios', 'Bethesda Softworks'),
('Monster Hunter Wilds', 'Acción y caza en ecosistemas dinámicos llenos de criaturas gigantes.', 'Capcom', 'Capcom'),
('Final Fantasy VII Rebirth', 'Segunda parte del remake del clásico RPG con historia expandida.', 'Square Enix', 'Square Enix'),
('Hades II', 'Roguelike de acción con mitología griega y combate dinámico.', 'Supergiant Games', 'Supergiant Games'),
('Call of Duty 2025', 'Shooter bélico con modos multijugador y campaña cinematográfica.', 'Infinity Ward', 'Activision'),
('EA Sports FC 25', 'Simulador de fútbol con modos competitivos y Ultimate Team.', 'EA Vancouver', 'Electronic Arts'),
('Assassins Creed Shadows', 'Aventura de acción ambientada en el Japón feudal.', 'Ubisoft Quebec', 'Ubisoft'),
('Star Wars Outlaws', 'Aventura de mundo abierto ambientada en el universo Star Wars.', 'Massive Entertainment', 'Ubisoft'),
('Civilization VII', 'Juego de estrategia por turnos centrado en la evolución de civilizaciones.', 'Firaxis Games', '2K Games');


INSERT INTO generos_videojuegos (id_videojuego, id_genero, es_principal, orden) VALUES
(1, 6, TRUE, 1),
(1, 2, FALSE, 2),
(2, 1, TRUE, 1),
(2, 6, FALSE, 2),
(2, 3, FALSE, 3),
(3, 2, TRUE, 1),
(3, 1, FALSE, 2),
(4, 1, TRUE, 1),
(4, 3, FALSE, 2),
(5, 2, TRUE, 1),
(5, 10, FALSE, 2),
(6, 4, TRUE, 1),
(6, 2, FALSE, 2),
(7, 9, TRUE, 1),
(8, 2, TRUE, 1),
(8, 3, FALSE, 2),
(8, 6, FALSE, 3),
(9, 3, TRUE, 1),
(9, 6, FALSE, 2),
(9, 2, FALSE, 3),
(10, 5, TRUE, 1);
