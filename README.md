# VoluntaRed: Portal de Gestión de Voluntariado

Proyecto individual de **Lenguaje de Programación III**, Universidad de Huánuco.
Autor: Alejandro Jeanpier Godoy Condezo (GitHub: JeanpierGC). Docente: Mg. Omar Sulca Correa.

Sistema web hecho con **Laravel 13** (PHP 8.3 o superior) para que las organizaciones sin fines de lucro publiquen convocatorias de voluntariado, aprueben postulaciones, registren la asistencia y emitan constancias en PDF.

## Funcionalidades por tipo de usuario

| Tipo | Qué puede hacer |
|---|---|
| Invitado | Ver la portada, registrarse, iniciar sesión, recuperar su contraseña y verificar una constancia con su código |
| Voluntario | Buscar convocatorias, postular, retirar su postulación, editar su perfil, ver y descargar constancias en PDF, leer avisos |
| Organización | Registrarse con RUC, publicar, editar y cerrar convocatorias, registrar coordinadores y asignarlos, ver reportes, editar su perfil |
| Coordinador | Aprobar o rechazar postulaciones y registrar asistencia y horas, solo de las convocatorias que tiene asignadas |
| Administrador | Validar organizaciones, administrar habilidades, ver el reporte general y exportarlo a CSV |

## Cómo ejecutarlo
Requisitos: PHP 8.3 o superior y Composer.

```
composer install
copy .env.example .env        (en Linux o Mac: cp .env.example .env)
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Luego abrir http://127.0.0.1:8000

La base de datos es SQLite (`database/database.sqlite`); si el archivo no existe, crearlo vacío antes de migrar. También se puede cargar `database/script.sql` (estructura y datos de prueba). Los correos de recuperación de contraseña se escriben en `storage/logs/laravel.log` (MAIL_MAILER=log).

Pruebas automáticas: `php artisan test` (46 pruebas).

## Usuarios de prueba
Solo datos de prueba. La contraseña de todos es `password`.

| Tipo | Correo |
|---|---|
| Administrador | admin@voluntared.test |
| Organización | organizacion@voluntared.test |
| Coordinador | coordinador@voluntared.test |
| Voluntario | voluntario@voluntared.test |

## Estructura (MVC)
La ruta (`routes/web.php`) llama al controlador, el controlador valida y consulta con los modelos, y la vista Blade solo muestra los datos.

```
app/Http/Controllers/   Auth, Admin, Organizacion, Coordinador, Voluntario
app/Http/Middleware/    VerificarRol (alias rol)
app/Models/             User, Convocatoria, Postulacion, Habilidad, Notificacion
app/Support/            ConstanciaPdf (generador de PDF sin librerías)
resources/views/        vistas Blade por rol
database/               migrations, seeders, factories, script.sql
tests/Feature/          pruebas de acceso por rol y de cada módulo
docs/                   informes de cada hito, diagramas y evidencias
```

## Documentación
Los informes de cada hito, los diagramas UML y las capturas están en la carpeta `docs/`.
