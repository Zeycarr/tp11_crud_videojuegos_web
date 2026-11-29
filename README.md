# Catálogo de videojuegos — TP de Base de Datos 1

Aplicación web local para consultar y administrar videojuegos. Está construida con PHP, PDO, MySQL y Bootstrap, y se adapta al esquema del catálogo compartido.

## Funciones

- **Read:** listado de videojuegos con desarrolladora, fecha, precio, clasificación y cantidad de géneros/plataformas.
- **Búsqueda y filtros:** por título y desarrolladora.
- **Create:** alta con selección de desarrolladora desde una lista relacionada.
- **Update:** edición de los datos del videojuego.
- **Delete:** eliminación con confirmación; MySQL elimina en cascada las relaciones y reseñas según el esquema.
- Validación del lado del servidor, consultas preparadas, escape de salida HTML y token CSRF para formularios que modifican datos.

La pantalla principal administra `videojuegos`. Las tablas de géneros, plataformas, usuarios y reseñas siguen disponibles en la base y en phpMyAdmin; la aplicación muestra sus relaciones sin alterar las relaciones existentes.

## Requisitos

- XAMPP con Apache, MySQL y PHP 8.1 o superior.
- Extensión `pdo_mysql` habilitada en PHP.
- Navegador con conexión a Internet para cargar Bootstrap desde su CDN.

## Instalación en XAMPP

1. Copiá la carpeta `catalogo-videojuegos` a `C:\xampp\htdocs\`.
2. Iniciá **Apache** y **MySQL** desde el panel de XAMPP.
3. Abrí `http://localhost/phpmyadmin/`, elegí **Importar** y seleccioná `script_BD.sql`. El script crea el esquema y datos de muestra sin borrar tablas existentes.
4. Abrí `http://localhost/catalogo-videojuegos/`.
5. Si tu MySQL usa otros datos, definí las variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASS` en el entorno de Apache/PHP. Para una configuración manual, usá `conexion.php.example` como referencia y guardá los datos locales en `conexion.php`; no subas contraseñas reales a GitHub.

La conexión predeterminada corresponde a una instalación local típica de XAMPP (`127.0.0.1`, puerto `3306`, base `catalogo_videojuegos`, usuario `root` y contraseña vacía). Si tu instalación tiene contraseña, configurá `DB_PASS`.

## Estructura

```text
catalogo-videojuegos/
├── assets/estilos.css
├── includes/funciones.php
├── conexion.php
├── conexion.php.example
├── eliminar.php
├── formulario.php
├── guardar.php
├── index.php
└── script_BD.sql
```

## Capturas para la entrega

Después de iniciar la aplicación en XAMPP, agregá capturas propias a `capturas/` que muestren el listado y el formulario de edición/alta. La imagen del diseñador de phpMyAdmin documenta el esquema de la base, pero no muestra la interfaz web funcionando; por eso no se presenta como captura de la aplicación.

## Base de datos

El script conserva las ocho tablas del material original: `desarrolladoras`, `generos`, `plataformas`, `usuarios`, `videojuegos`, `videojuego_genero`, `videojuego_plataforma` y `resenas`. Los registros de prueba son ficticios.

## Configuración de seguridad

No publiques credenciales reales. El archivo `.gitignore` excluye configuraciones locales y registros. Antes de desplegar en un servidor público, configurá un usuario MySQL con permisos limitados, una contraseña segura y HTTPS.

