-- ============================================================
-- QuizBomb - Esquema de base de datos
-- Compatible con MySQL / MariaDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS quizbomb
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE quizbomb;

-- Tabla de jugadores / partidas (puntajes)
CREATE TABLE IF NOT EXISTS jugadores (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre        VARCHAR(100)  NOT NULL,
  categoria     VARCHAR(50)   NOT NULL,
  puntaje       INT UNSIGNED  NOT NULL DEFAULT 0,
  maximo        INT UNSIGNED  NOT NULL DEFAULT 20,
  fecha         DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_categoria (categoria),
  INDEX idx_puntaje   (puntaje DESC),
  INDEX idx_fecha     (fecha DESC)
) ENGINE=InnoDB;

-- Tabla de quizzes (opcional, para catálogo)
CREATE TABLE IF NOT EXISTS quizzes (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  codigo        VARCHAR(50)   NOT NULL UNIQUE,   -- ej: generalAnime
  nombre        VARCHAR(100)  NOT NULL,          -- ej: Anime - General
  descripcion   TEXT          NULL,
  activo        TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Datos iniciales de quizzes
INSERT INTO quizzes (codigo, nombre) VALUES
  ('generalAnime',           'Anime - General'),
  ('generalHistoria',        'Historia - General'),
  ('generalDeportes',        'Deportes - General'),
  ('generalLiteratura',      'Literatura - General'),
  ('generalCultura_General', 'Cultura General - General'),
  ('generalProgramacion',    'Programación - General'),
  ('generalMusica',          'Música - General'),
  ('generalVideojuegos',     'Videojuegos - General'),
  ('generalMarvel',          'Marvel - General')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Vista útil para el ranking
CREATE OR REPLACE VIEW v_ranking AS
SELECT
  id,
  nombre,
  categoria,
  puntaje,
  maximo,
  fecha,
  RANK() OVER (PARTITION BY categoria ORDER BY puntaje DESC, fecha ASC) AS puesto_categoria,
  RANK() OVER (ORDER BY puntaje DESC, fecha ASC) AS puesto_global
FROM jugadores;
