# SistemaHipermediaAdaptativoFisica

**Página del trabajo:** https://cardel.github.io/trabajos/c04.html

Proyecto inicial en Laravel de una aplicación web para apoyar la enseñanza de física en grado 10°.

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

La rama [`avance-mayo-2018`](https://github.com/cardel-trabajos-de-grado/C04-SistemaHipermediaAdaptativoFisica/tree/avance-mayo-2018) guarda el código más completo que se conserva, del 15 de mayo de 2018. Trae el ingreso con tres roles (administrador, docente y estudiante), el registro de usuarios y docentes, la edición del perfil y las tablas de temas y cuestionarios.

La rama `master` guarda la plantilla de Laravel 5.0, con dos commits de marzo de 2018. Las ramas `desarrollador-Natalia` y `desarrollador-Sebastian` solo cambian comentarios de prueba en `app/Http/routes.php` y `app/User.php`.

Ninguna rama trae las unidades de física, la prueba de estilo cognitivo ni la navegación adaptativa que describe el artículo.

## Tecnologías

PHP, Laravel 5.0 y Bootstrap. La conexión por defecto es MySQL.

## Estructura del repositorio

| Ruta | Contenido |
|---|---|
| `app/Http/` | Rutas y controladores de la plantilla |
| `resources/views/` | Vistas de bienvenida, inicio e ingreso |
| `database/migrations/` | Tablas de usuarios y de recuperación de contraseñas |
| `config/` | Configuración de Laravel |

## Cómo ejecutarlo

Los pasos salen del código y no se volvieron a probar.

1. Instalar Composer, MySQL y una versión de PHP compatible con Laravel 5.0, con las extensiones `mbstring`, `mcrypt` y `openssl`. El mínimo declarado es PHP 5.4.
2. Ejecutar `composer install` y copiar `.env.example` como `.env`.
3. Crear la base de datos `sistemahipermedia_fisica` y ajustar la conexión en `.env`.
4. Ejecutar `php artisan key:generate`, `php artisan migrate` y `php artisan serve`.

## Resultados

El artículo reporta pruebas de la aplicación con 20 estudiantes de la institución. El 90 % consideró que las imágenes se relacionan con el texto y el 85 % encontró apropiada la apariencia. Todos quedaron clasificados en el perfil dependiente del campo. También tuvieron dificultades para recordar información que la aplicación ya les había mostrado.

## Limitaciones

- Estos resultados corresponden a la aplicación descrita en el artículo y no se pueden reproducir con este código.
- Las únicas pruebas automáticas son las de ejemplo de Laravel.

## Licencia

El repositorio no incluye un archivo de licencia. `composer.json` conserva la licencia MIT que declara la plantilla de Laravel.
