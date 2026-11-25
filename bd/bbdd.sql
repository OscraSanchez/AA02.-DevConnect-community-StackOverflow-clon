-- Creacion de base de datos
CREATE DATABASE IF NOT EXISTS db_devconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE db_devconnect;

-- Tabla USUARIOS
CREATE TABLE tbl_usuarios (
  id INT NOT NULL AUTO_INCREMENT,
  username VARCHAR(30) NOT NULL,
  nombre_real VARCHAR(60) NOT NULL,
  email VARCHAR(80) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_username (username),
  UNIQUE KEY uq_email (email)
) ENGINE=InnoDB;

-- tabla PREGUNTAS
CREATE TABLE tbl_preguntas (
  id INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  descripcion TEXT NOT NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_pregunta_usuario FOREIGN KEY (id_usuario) REFERENCES tbl_usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla RESPUESTAS donde habra un máximo 500 caracteres en el texto
CREATE TABLE tbl_respuestas (
  id INT NOT NULL AUTO_INCREMENT,
  id_pregunta INT NOT NULL,
  id_usuario INT NOT NULL,
  texto VARCHAR(500) NOT NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_respuesta_pregunta FOREIGN KEY (id_pregunta) REFERENCES tbl_preguntas (id) ON DELETE CASCADE,
  CONSTRAINT fk_respuesta_usuario FOREIGN KEY (id_usuario) REFERENCES tbl_usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- tabla de LIKES DE PREGUNTAS el UNIQUE evita que un usuario haga más de un like a la misma pregunta
CREATE TABLE tbl_likes_preguntas (
  id INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  id_pregunta INT NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_like_pregunta (id_usuario, id_pregunta),
  CONSTRAINT fk_likep_usuario FOREIGN KEY (id_usuario) REFERENCES tbl_usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_likep_pregunta FOREIGN KEY (id_pregunta) REFERENCES tbl_preguntas (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- tabla de LIKES DE RESPUESTAS
CREATE TABLE tbl_likes_respuestas (
  id INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  id_respuesta INT NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_like_respuesta (id_usuario, id_respuesta),
  CONSTRAINT fk_liker_usuario FOREIGN KEY (id_usuario) REFERENCES tbl_usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_liker_respuesta FOREIGN KEY (id_respuesta) REFERENCES tbl_respuestas (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- tabla de  ADJUNTOS para los archivos
CREATE TABLE tbl_adjuntos (
  id INT NOT NULL AUTO_INCREMENT,
  id_pregunta INT NULL,
  id_respuesta INT NULL,
  nombre_original VARCHAR(100) NOT NULL,
  nombre_archivo VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_adjunto_pregunta FOREIGN KEY (id_pregunta) REFERENCES tbl_preguntas (id) ON DELETE CASCADE,
  CONSTRAINT fk_adjunto_respuesta FOREIGN KEY (id_respuesta) REFERENCES tbl_respuestas (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- tabla de AMISTADES donde mostraremos el estado: 'pendiente' (solicitud enviada) o 'aceptada'
CREATE TABLE tbl_amistades (
  id INT NOT NULL AUTO_INCREMENT,
  id_solicitante INT NOT NULL,
  id_destinatario INT NOT NULL,
  estado VARCHAR(10) NOT NULL DEFAULT 'pendiente',
  PRIMARY KEY (id),
  UNIQUE KEY uq_amistad (id_solicitante, id_destinatario),
  CONSTRAINT fk_amistad_solicitante FOREIGN KEY (id_solicitante) REFERENCES tbl_usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_amistad_destinatario FOREIGN KEY (id_destinatario) REFERENCES tbl_usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- tabla MENSAJES PRIVADOS
CREATE TABLE tbl_mensajes (
  id INT NOT NULL AUTO_INCREMENT,
  id_emisor INT NOT NULL,
  id_receptor INT NOT NULL,
  texto VARCHAR(500) NOT NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_mensaje_emisor FOREIGN KEY (id_emisor) REFERENCES tbl_usuarios (id) ON DELETE CASCADE,
  CONSTRAINT fk_mensaje_receptor FOREIGN KEY (id_receptor) REFERENCES tbl_usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;
