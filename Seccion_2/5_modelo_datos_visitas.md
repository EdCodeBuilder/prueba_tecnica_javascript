## 5) Modelo de datos para visitas y analítica

### Objetivo
Registrar visitas a puntos de gestión y permitir analítica sobre distancias, volumen de visitas y tiempos de atención.

### Entidades
- **Punto**: lugares a visitar.
- **Visita**: cada evento de visita con tiempos y estado.
- **Agente** (o Usuario): quien realiza la visita.

### Esquema (SQL)
```sql
CREATE TABLE agentes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE
);

CREATE TABLE puntos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  direccion VARCHAR(200),
  lat DECIMAL(9,6) NOT NULL,
  lng DECIMAL(9,6) NOT NULL,
  categoria VARCHAR(60)
);

CREATE TABLE visitas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  agente_id INT NOT NULL,
  punto_id INT NOT NULL,
  fecha_programada DATETIME,
  fecha_inicio DATETIME,
  fecha_fin DATETIME,
  estado ENUM('programada','en_progreso','completada','cancelada') DEFAULT 'programada',
  notas TEXT,
  FOREIGN KEY (agente_id) REFERENCES agentes(id),
  FOREIGN KEY (punto_id) REFERENCES puntos(id),
  INDEX (punto_id),
  INDEX (agente_id),
  INDEX (fecha_inicio),
  INDEX (fecha_fin)
);
```

### Métricas y consultas
- **Distancia entre puntos**: usar fórmula de Haversine en SQL o en capa de aplicación.
```sql
-- Distancia (km) entre dos puntos (p1, p2)
SELECT 6371 * 2 * ASIN(SQRT( POWER(SIN(RADIANS(p2.lat-p1.lat)/2),2)
    + COS(RADIANS(p1.lat)) * COS(RADIANS(p2.lat)) * POWER(SIN(RADIANS(p2.lng-p1.lng)/2),2) )) AS km
FROM puntos p1, puntos p2
WHERE p1.id = :p1 AND p2.id = :p2;
```
- **Puntos con más visitas**:
```sql
SELECT p.id, p.nombre, COUNT(v.id) AS total
FROM puntos p
JOIN visitas v ON v.punto_id = p.id
GROUP BY p.id, p.nombre
ORDER BY total DESC
LIMIT 10;
```
- **Puntos con mayor tiempo de visita**:
```sql
SELECT p.id, p.nombre,
       AVG(TIMESTAMPDIFF(MINUTE, v.fecha_inicio, v.fecha_fin)) AS minutos_promedio
FROM puntos p
JOIN visitas v ON v.punto_id = p.id
WHERE v.fecha_inicio IS NOT NULL AND v.fecha_fin IS NOT NULL
GROUP BY p.id, p.nombre
ORDER BY minutos_promedio DESC
LIMIT 10;
```

### Consideraciones
- Índices por `punto_id`, `agente_id` y fechas para analítica eficiente.
- Guardar `lat/lng` en `DECIMAL(9,6)` para precisión urbana (~0.11 m).
- Para mapas/calor: materializar vistas agregadas diarias/semanales.


