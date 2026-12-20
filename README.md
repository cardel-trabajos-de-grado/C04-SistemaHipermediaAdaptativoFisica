# SistemaHipermediaAdaptativoFisica

**Página del trabajo:** https://cardel.github.io/trabajos/c04.html

Avance en Laravel de una aplicación web para apoyar la enseñanza de física en grado 10°.

| Dato | Detalle |
|---|---|
| Trabajo de grado | Aplicación prototipo hipermedia con características adaptativas como herramienta de apoyo para la enseñanza de la asignatura de física para los estudiantes de la Institución Educativa Juan María Céspedes del grado 10° |
| Autores | Johan Sebastián Cárdenas Sánchez, Natalia Rubiano Silva |
| Director | Carlos Andrés Delgado Saavedra |
| Universidad y programa | Universidad del Valle, sede Tuluá. Ingeniería de Sistemas |
| Año | 2018 |
| Repositorios del trabajo | [C04-SistemaHipermediaAdaptativoFisica](https://github.com/cardel-trabajos-de-grado/C04-SistemaHipermediaAdaptativoFisica): proyecto inicial de la aplicación |

## De qué trata

En la institución, ubicada en Tuluá, la física se enseña solo en los dos últimos grados, con tres horas semanales. El trabajo se propuso desarrollar una aplicación que apoyara esa enseñanza y adaptara la navegación al estilo cognitivo de cada estudiante.

Un artículo de los autores sobre el trabajo describe la aplicación construida. Una prueba digital de figuras enmascaradas clasifica al estudiante: quien es independiente del campo navega con libertad y quien es dependiente del campo sigue un recorrido lineal. Los contenidos son seis unidades de cinemática, escogidas a partir de encuestas a 120 estudiantes y tres docentes. El diseño siguió la metodología METHADIS.

## Qué contiene este repositorio

Esta rama guarda el código de la aplicación al 15 de mayo de 2018, cuando los autores la llamaban Fisimática. La rama [`master`](https://github.com/cardel-trabajos-de-grado/C04-SistemaHipermediaAdaptativoFisica/tree/master) guarda la plantilla inicial.

| Parte | Estado |
|---|---|
| Página de inicio, registro e ingreso | Con código |
| Roles de administrador, docente y estudiante, con rutas restringidas | Con código |
| Registro de docentes y edición del perfil | Con código |
| Recuperación de la contraseña por correo | Con código |
| Temas y cuestionarios | Solo las tablas y los modelos |
| Unidades de física, prueba de estilo cognitivo y navegación adaptativa | No están |

Antes de publicarla se quitaron las fotos de perfil, el archivo `.env` y los íconos de la página, y el correo de envío de `config/mail.php` se cambió por uno de ejemplo. Por eso la página de inicio se ve sin imágenes.

## Tecnologías

PHP, Laravel 5.0 y Bootstrap. La conexión por defecto es MySQL.

## Estructura del repositorio

| Ruta | Contenido |
|---|---|
| `app/Http/` | Rutas, controladores y control de acceso por rol |
| `resources/views/` | Vistas de inicio, administrador, docente y estudiante |
| `database/migrations/` | Tablas de usuarios, roles, temas y cuestionarios |
| `config/` | Configuración de Laravel |

## Cómo ejecutarlo

Los pasos salen del código y no se volvieron a probar.

1. Instalar Composer, MySQL y una versión de PHP compatible con Laravel 5.0, con las extensiones `mbstring`, `mcrypt` y `openssl`. El mínimo declarado es PHP 5.4.
2. Ejecutar `composer install` y crear un archivo `.env` con `APP_KEY` y los datos de la base y del correo.
3. Crear una base de datos vacía y escribir su conexión en `.env`.
4. Ejecutar `php artisan key:generate`, `php artisan migrate` y `php artisan serve`.

## Resultados

El artículo reporta pruebas de la aplicación con 20 estudiantes de la institución. El 90 % consideró que las imágenes se relacionan con el texto y el 85 % encontró apropiada la apariencia. Todos quedaron clasificados en el perfil dependiente del campo. También tuvieron dificultades para recordar información que la aplicación ya les había mostrado.

## Limitaciones

- Estos resultados corresponden a la aplicación descrita en el artículo y no se pueden reproducir con este código.
- Las únicas pruebas automáticas son las de ejemplo de Laravel.

## Licencia

El repositorio no incluye un archivo de licencia. `composer.json` conserva la licencia MIT que declara la plantilla de Laravel.
