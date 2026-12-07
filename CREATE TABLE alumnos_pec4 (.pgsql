CREATE TABLE alumnos_pec4 (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    modulo VARCHAR(100) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO alumnos_pec4 (nombre, modulo)
VALUES ('Antoni Orengo Roset', 'Despliegue de Aplicaciones Web - PEC4');

SELECT * FROM alumnos_pec4;