-- Base de Datos 1 - Catálogo de videojuegos
-- Instalación: importar este archivo desde phpMyAdmin.
-- El script crea las tablas si todavía no existen y agrega datos de ejemplo
-- con identificadores estables para que volver a importarlo no duplique filas.
CREATE DATABASE IF NOT EXISTS catalogo_videojuegos
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catalogo_videojuegos;

CREATE TABLE IF NOT EXISTS desarrolladoras (
  id_desarrolladora INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  pais_origen VARCHAR(50),
  sitio_web VARCHAR(150)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS generos (
  id_genero INT AUTO_INCREMENT PRIMARY KEY,
  nombre_genero VARCHAR(50) NOT NULL UNIQUE,
  descripcion TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS plataformas (
  id_plataforma INT AUTO_INCREMENT PRIMARY KEY,
  nombre_plataforma VARCHAR(50) NOT NULL,
  fabricante VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  fecha_registro DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS videojuegos (
  id_videojuego INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  fecha_lanzamiento DATE,
  precio DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  clasificacion_edad VARCHAR(10),
  id_desarrolladora INT,
  CONSTRAINT fk_videojuegos_desarrolladoras FOREIGN KEY (id_desarrolladora)
    REFERENCES desarrolladoras (id_desarrolladora) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS videojuego_genero (
  id_videojuego INT NOT NULL,
  id_genero INT NOT NULL,
  PRIMARY KEY (id_videojuego, id_genero),
  CONSTRAINT fk_vg_videojuegos FOREIGN KEY (id_videojuego)
    REFERENCES videojuegos (id_videojuego) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_vg_generos FOREIGN KEY (id_genero)
    REFERENCES generos (id_genero) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS videojuego_plataforma (
  id_videojuego INT NOT NULL,
  id_plataforma INT NOT NULL,
  fecha_disponibilidad DATE,
  PRIMARY KEY (id_videojuego, id_plataforma),
  CONSTRAINT fk_vp_videojuegos FOREIGN KEY (id_videojuego)
    REFERENCES videojuegos (id_videojuego) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_vp_plataformas FOREIGN KEY (id_plataforma)
    REFERENCES plataformas (id_plataforma) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS resenas (
  id_resena INT AUTO_INCREMENT PRIMARY KEY,
  id_videojuego INT NOT NULL,
  id_usuario INT NOT NULL,
  calificacion INT CHECK (calificacion BETWEEN 1 AND 5),
  comentario TEXT,
  fecha_publicacion DATE NOT NULL,
  CONSTRAINT fk_resenas_videojuegos FOREIGN KEY (id_videojuego)
    REFERENCES videojuegos (id_videojuego) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_resenas_usuarios FOREIGN KEY (id_usuario)
    REFERENCES usuarios (id_usuario) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO desarrolladoras (id_desarrolladora, nombre, pais_origen, sitio_web) VALUES
(1, 'Nintendo EPD', 'Japón', 'https://www.nintendo.com'),
(2, 'CD Projekt Red', 'Polonia', 'https://www.cdprojektred.com'),
(3, 'FromSoftware', 'Japón', 'https://www.fromsoftware.jp'),
(4, 'Rockstar Games', 'Estados Unidos', 'https://www.rockstargames.com'),
(5, 'ConcernedApe', 'Estados Unidos', NULL);

INSERT IGNORE INTO generos (id_genero, nombre_genero, descripcion) VALUES
(1, 'Acción', 'Juegos orientados al combate y reflejos.'),
(2, 'RPG', 'Juegos de rol con progresión de personajes.'),
(3, 'Aventura', 'Juegos centrados en la exploración y la historia.'),
(4, 'Simulación', 'Juegos que recrean actividades de la vida real.'),
(5, 'Mundo abierto', 'Juegos con grandes mapas de exploración libre.');

INSERT IGNORE INTO plataformas (id_plataforma, nombre_plataforma, fabricante) VALUES
(1, 'PC', 'Varios'), (2, 'Nintendo Switch', 'Nintendo'),
(3, 'PlayStation 5', 'Sony'), (4, 'Xbox Series X', 'Microsoft');

INSERT IGNORE INTO usuarios (id_usuario, nombre_usuario, email, fecha_registro) VALUES
(1, 'GamerPro99', 'gamerpro99@email.com', '2024-01-15'),
(2, 'LunaPlays', 'luna.plays@email.com', '2024-03-10'),
(3, 'MarcoRPG', 'marco.rpg@email.com', '2024-05-22'),
(4, 'ZeldaFan_AR', 'zeldafan.ar@email.com', '2024-07-01');

INSERT IGNORE INTO videojuegos (id_videojuego, titulo, fecha_lanzamiento, precio, clasificacion_edad, id_desarrolladora) VALUES
(1, 'The Witcher 3: Wild Hunt', '2015-05-19', 39.99, '18+', 2),
(2, 'The Legend of Zelda: Tears of the Kingdom', '2023-05-12', 69.99, '10+', 1),
(3, 'Elden Ring', '2022-02-25', 59.99, '18+', 3),
(4, 'Cyberpunk 2077', '2020-12-10', 29.99, '18+', 2),
(5, 'Red Dead Redemption 2', '2018-10-26', 59.99, '18+', 4),
(6, 'Super Mario Odyssey', '2017-10-27', 49.99, '7+', 1),
(7, 'Stardew Valley', '2016-02-26', 14.99, '10+', 5);

INSERT IGNORE INTO videojuego_genero (id_videojuego, id_genero) VALUES
(1,2),(2,1),(2,2),(3,1),(3,2),(3,5),(4,2),(4,5),(5,1),(5,3),(5,5),(6,3),(7,2),(7,4);

INSERT IGNORE INTO videojuego_plataforma (id_videojuego, id_plataforma, fecha_disponibilidad) VALUES
(1,1,'2015-05-19'),(1,3,'2022-12-14'),(2,2,'2023-05-12'),
(3,1,'2022-02-25'),(3,3,'2022-02-25'),(3,4,'2022-02-25'),
(4,1,'2020-12-10'),(4,3,'2022-02-15'),(5,1,'2019-11-05'),
(5,4,'2018-10-26'),(6,2,'2017-10-27'),(7,1,'2016-02-26'),(7,2,'2017-10-05');

INSERT IGNORE INTO resenas (id_resena, id_videojuego, id_usuario, calificacion, comentario, fecha_publicacion) VALUES
(1,1,1,5,'Excelente obra maestra de los RPGs.','2024-02-01'),
(2,1,2,5,'Historia y personajes inolvidables.','2024-03-20'),
(3,1,3,4,'Muy bueno, aunque el inventario es incómodo.','2024-06-02'),
(4,2,4,5,'Una aventura enorme para explorar.','2024-07-15'),
(5,3,1,5,'Desafiante y con un mundo espectacular.','2024-04-05'),
(6,3,2,5,'Mi juego favorito del año.','2024-04-18'),
(7,3,3,4,'Difícil pero muy recompensante.','2024-06-10'),
(8,4,1,4,'Mejoró muchísimo con las actualizaciones.','2024-05-01'),
(9,4,2,3,'Buena ambientación, historia irregular.','2024-05-30'),
(10,5,2,5,'Narrativa de primer nivel.','2024-08-12'),
(11,5,3,5,'Un western muy inmersivo.','2024-08-25'),
(12,6,4,5,'Divertidísimo y lleno de ideas.','2024-07-20'),
(13,6,2,4,'Muy bien logrado para todas las edades.','2024-09-03'),
(14,7,4,4,'Relajante y adictivo.','2024-09-15');
