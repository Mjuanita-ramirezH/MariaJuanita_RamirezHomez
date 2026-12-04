-- =============================================================
-- Sistema de Gestión de Beneficios SENA - Bienestar al Aprendiz
-- Base de datos: programas_sena  (Etapa 2)
-- =============================================================

DROP DATABASE IF EXISTS programas_sena;
CREATE DATABASE programas_sena CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE programas_sena;

-- 1. Roles: Coordinador, Aprendiz
CREATE TABLE rol (
  id_rol INT AUTO_INCREMENT,
  nombre TEXT NOT NULL,
  CONSTRAINT pk_rol PRIMARY KEY (id_rol)
) ENGINE=InnoDB;

-- 2. Tipos de documento
CREATE TABLE tipo_documento (
  id_tipo_documento INT AUTO_INCREMENT,
  nombre TEXT NOT NULL,
  CONSTRAINT pk_tipo_documento PRIMARY KEY (id_tipo_documento)
) ENGINE=InnoDB;

-- 3. Estados del aprendiz: En formación, Retirado, Graduado
CREATE TABLE estado_aprendiz (
  id_estado_apre INT AUTO_INCREMENT,
  nombre TEXT NOT NULL,
  CONSTRAINT pk_estado_aprendiz PRIMARY KEY (id_estado_apre)
) ENGINE=InnoDB;

-- 4. Niveles de formación: Técnico, Tecnólogo...
CREATE TABLE nivel_formacion (
  id_nivel_forma INT AUTO_INCREMENT,
  nombre TEXT NOT NULL,
  CONSTRAINT pk_nivel_formacion PRIMARY KEY (id_nivel_forma)
) ENGINE=InnoDB;

-- 5. Ambientes: el id es el número del salón (ej. 4111 = bloque 4, piso 1, salón 11)
CREATE TABLE ambiente (
  id_ambiente INT UNSIGNED NOT NULL,
  descripcion VARCHAR(100) NULL,
  CONSTRAINT pk_ambiente PRIMARY KEY (id_ambiente)
) ENGINE=InnoDB;

-- 6. Formación (programa + ficha). Se carga por CSV.
CREATE TABLE formacion (
  ficha_forma INT UNSIGNED NOT NULL,
  nom_forma TEXT NOT NULL,
  id_nivel_forma INT NOT NULL,
  jornada_forma VARCHAR(20) NOT NULL,
  id_ambiente INT UNSIGNED NOT NULL,
  CONSTRAINT pk_formacion PRIMARY KEY (ficha_forma),
  CONSTRAINT fk_formacion_nivel FOREIGN KEY (id_nivel_forma)
    REFERENCES nivel_formacion (id_nivel_forma) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_formacion_ambiente FOREIGN KEY (id_ambiente)
    REFERENCES ambiente (id_ambiente) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 7. Usuarios: coordinador y aprendices.
-- contrasena solo la usa el coordinador; estado_apre y ficha solo los aprendices.
CREATE TABLE usuario (
  documento INT UNSIGNED NOT NULL,
  id_tipo_documento INT NOT NULL,
  nombres_aprendiz TEXT NOT NULL,
  correo_apre VARCHAR(100) NULL,
  tel_apre VARCHAR(20) NULL,
  id_rol INT NOT NULL,
  estado_apre INT NULL,
  ficha INT UNSIGNED NULL,
  contrasena VARCHAR(255) NULL,
  CONSTRAINT pk_usuario PRIMARY KEY (documento),
  CONSTRAINT fk_usuario_tipo_documento FOREIGN KEY (id_tipo_documento)
    REFERENCES tipo_documento (id_tipo_documento) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_usuario_rol FOREIGN KEY (id_rol)
    REFERENCES rol (id_rol) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_usuario_estado FOREIGN KEY (estado_apre)
    REFERENCES estado_aprendiz (id_estado_apre) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_usuario_formacion FOREIGN KEY (ficha)
    REFERENCES formacion (ficha_forma) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 8. Estados del beneficio: Abierto, Cerrado
CREATE TABLE estado_beneficio (
  id_estado_benef INT AUTO_INCREMENT,
  nombre TEXT NOT NULL,
  CONSTRAINT pk_estado_beneficio PRIMARY KEY (id_estado_benef)
) ENGINE=InnoDB;

-- 9. Beneficios: los crea el coordinador por formulario
CREATE TABLE beneficio (
  id_benef INT AUTO_INCREMENT,
  beneficio TEXT NOT NULL,
  estado_benef INT NOT NULL,
  cupos_benef INT UNSIGNED NOT NULL,
  valor_benf DECIMAL(12,2) NOT NULL DEFAULT 0,
  condiciones VARCHAR(500) NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NOT NULL,
  CONSTRAINT pk_beneficio PRIMARY KEY (id_benef),
  CONSTRAINT fk_beneficio_estado FOREIGN KEY (estado_benef)
    REFERENCES estado_beneficio (id_estado_benef) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_beneficio_valor CHECK (valor_benf >= 0),
  CONSTRAINT chk_beneficio_fechas CHECK (fecha_fin >= fecha_inicio)
) ENGINE=InnoDB;

-- 10. Estados de la postulación: Pendiente, Aprobada, Rechazada, Anulada
CREATE TABLE estado_postulacion (
  id_estado_postulacion INT AUTO_INCREMENT,
  nombre TEXT NOT NULL,
  CONSTRAINT pk_estado_postulacion PRIMARY KEY (id_estado_postulacion)
) ENGINE=InnoDB;

-- 11. Postulaciones: la solicitud del aprendiz desde el index
CREATE TABLE postulacion (
  id_postulacion INT AUTO_INCREMENT,            -- número de radicado
  documento INT UNSIGNED NOT NULL,
  id_benef INT NOT NULL,
  fecha_postulacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  archivo VARCHAR(255) NOT NULL,                -- ruta del PDF
  id_estado_postulacion INT NOT NULL,
  fecha_respuesta DATETIME NULL,
  observacion VARCHAR(255) NULL,
  CONSTRAINT pk_postulacion PRIMARY KEY (id_postulacion),
  CONSTRAINT fk_postulacion_usuario FOREIGN KEY (documento)
    REFERENCES usuario (documento) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_postulacion_beneficio FOREIGN KEY (id_benef)
    REFERENCES beneficio (id_benef) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_postulacion_estado FOREIGN KEY (id_estado_postulacion)
    REFERENCES estado_postulacion (id_estado_postulacion) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 12. Estados de la asignación: Activa, Finalizada
CREATE TABLE estado_asignacion (
  id_estado_asignacion INT AUTO_INCREMENT,
  nombre TEXT NOT NULL,
  CONSTRAINT pk_estado_asignacion PRIMARY KEY (id_estado_asignacion)
) ENGINE=InnoDB;

-- 13. Asignaciones: el beneficio entregado cuando se aprueba una postulación
CREATE TABLE asignacion (
  id_asignacion INT AUTO_INCREMENT,
  id_postulacion INT NOT NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NULL,                          -- se llena con la devolución
  id_estado_asignacion INT NOT NULL,
  observacion VARCHAR(255) NULL,                -- motivo de la devolución
  CONSTRAINT pk_asignacion PRIMARY KEY (id_asignacion),
  CONSTRAINT uq_asignacion_postulacion UNIQUE (id_postulacion),
  CONSTRAINT fk_asignacion_postulacion FOREIGN KEY (id_postulacion)
    REFERENCES postulacion (id_postulacion) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_asignacion_estado FOREIGN KEY (id_estado_asignacion)
    REFERENCES estado_asignacion (id_estado_asignacion) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_asignacion_fechas CHECK (fecha_fin IS NULL OR fecha_fin >= fecha_inicio)
) ENGINE=InnoDB;

-- =============================================================
-- Datos de los catálogos (necesarios para que el sistema funcione)
-- =============================================================
INSERT INTO rol (nombre) VALUES ('Coordinador'), ('Aprendiz');
INSERT INTO tipo_documento (nombre) VALUES ('Cédula de ciudadanía'), ('Tarjeta de identidad'), ('Cédula de extranjería'), ('Permiso por protección temporal');
INSERT INTO estado_aprendiz (nombre) VALUES ('En formación'), ('Retirado'), ('Graduado');
INSERT INTO nivel_formacion (nombre) VALUES ('Técnico'), ('Tecnólogo');
INSERT INTO estado_beneficio (nombre) VALUES ('Abierto'), ('Cerrado');
INSERT INTO estado_postulacion (nombre) VALUES ('Pendiente'), ('Aprobada'), ('Rechazada'), ('Anulada');
INSERT INTO estado_asignacion (nombre) VALUES ('Activa'), ('Finalizada');
