# Naruto CRUD con HTML, CSS y Bootstrap

Aplicativo web sencillo en PHP con vistas HTML, estilos Bootstrap y MySQL para manejar un CRUD local de personajes de Naruto.

## Lo que incluye

- Modulo visual de personajes con Bootstrap.
- Consulta visual para ver y eliminar personajes importados.
- Sincronizacion manual controlada desde la API de Dattebayo.
- Script SQL para crear la base de datos.
- Archivo de conexion a MySQL en `config/database.php`.

## Estructura

```text
actions/
assets/
config/
database/
includes/
character_show.php
index.php
```

## Como ejecutarlo

1. Crea la base de datos con `database/schema.sql`.
2. Ajusta credenciales en `config/database.php`.
3. Levanta el proyecto con PHP:

```bash
php -S localhost:8000
```

4. Abre `http://localhost:8000`.

## Funcionalidades

- Buscar personajes guardados.
- Importar personajes desde Dattebayo por nombre, pagina y limite.
- Eliminar personajes con borrado logico.
- Ver detalle completo de cada personaje.

## Ideas para crecer el aplicativo

- Panel de clanes, aldeas y organizaciones.
- Filtro por naturaleza de chakra, rango o afiliacion.
- Favoritos y personajes destacados.
- Historial visual de sincronizaciones.
- Dashboard con metricas del universo Naruto.
