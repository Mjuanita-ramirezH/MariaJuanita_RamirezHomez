-- Crea el primer coordinador para poder entrar al sistema.
-- Documento: 1000000001   Contraseña: Coordinador2026*
-- La contraseña está cifrada con password_hash() de PHP (no se guarda en texto plano).
USE programa_sena;

INSERT INTO usuario (documento, id_tipo_documento, nombres_aprendiz, correo_apre, tel_apre, id_rol, estado_apre, ficha, contrasena)
VALUES (1000000001, 1, 'Coordinador Bienestar', 'bienestar@sena.edu.co', '3000000000',
        (SELECT id_rol FROM rol WHERE nombre = 'Coordinador'), NULL, NULL,
        '$2y$10$UOyTPlStw5IXzVwyIiw3EuWNRDzsQw0jpizujRabsRqUTnt18BsNi');
