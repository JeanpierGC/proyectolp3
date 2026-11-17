# VoluntaRed — Portal de Gestión de Voluntariado (Hito 1)

Proyecto grupal de **Lenguaje de Programación III** · Universidad de Huánuco.

Sistema web hecho con **Laravel 13** (PHP 8.3+) para que las organizaciones sin fines de lucro publiquen convocatorias de voluntariado, aprueben postulaciones, registren la asistencia y emitan constancias. Este **Hito 1** entrega la base funcional: autenticación, vistas con datos de ejemplo, navegación por tipo de usuario y paleta de colores.

## Qué incluye el Hito 1
- Registro, inicio y cierre de sesión (`app/Http/Controllers/Auth/`).
- 4 tipos de usuario + invitado: **voluntario, organización, coordinador y administrador**.
- Rutas protegidas con middleware `auth`, `guest` y `rol:...` (si otro tipo de usuario escribe la URL recibe **403**).
- Vistas Blade con formularios (`@csrf` y errores de validación) y tablas con **datos de ejemplo** definidos en los controladores (no hay consultas a la base de datos en esas vistas).
- Layout común (`resources/views/layouts/app.blade.php`) con menú, encabezado y pie.
- Paleta de colores con variables CSS (`public/css/app.css`), documentada en `docs/branding.md`.
- Migraciones y seeder con un usuario por tipo.

## Cómo ejecutarlo
Requisitos: PHP 8.3 o superior, Composer.

```
composer install
copy .env.example .env        (en Linux/Mac: cp .env.example .env)
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
Luego abrir http://127.0.0.1:8000

La base de datos por defecto es SQLite (`database/database.sqlite`). Si el archivo no existe, Laravel pregunta si lo crea al ejecutar `php artisan migrate`; responder que sí. No hace falta instalar Node ni MySQL para este hito.

Pruebas automáticas: `php artisan test`

## Usuarios de prueba
Solo datos de prueba (no son contraseñas reales). La contraseña de todos es `password`.

| Tipo | Correo | Contraseña |
|---|---|---|
| Administrador | admin@voluntared.test | password |
| Organización | organizacion@voluntared.test | password |
| Coordinador | coordinador@voluntared.test | password |
| Voluntario | voluntario@voluntared.test | password |

También se puede crear una cuenta nueva de voluntario u organización desde `/registro`.

## Estructura (MVC)
La ruta (`routes/web.php`) llama al controlador, el controlador prepara los datos y devuelve la vista; la vista solo los muestra.

```
app/Http/Controllers/   Auth/, Admin/, Organizacion/, Coordinador/, Voluntario/
app/Http/Middleware/    VerificarRol.php
resources/views/        layouts/, partials/, auth/, admin/, organizacion/, coordinador/, voluntario/, errors/
public/css/app.css      paleta de colores (variables CSS)
database/seeders/       usuarios de prueba
docs/                   branding.md, matriz_navegacion.md, bitacora.md, bitacora.docx, guia_git.md, evidencias/
```

## Documentación del hito
- [Matriz de navegación](docs/matriz_navegacion.md)
- [Branding / paleta de colores](docs/branding.md)
- [Bitácora de desarrollo](docs/bitacora.md)
- [Guía de Git y entrega](docs/guia_git.md)
- Capturas de pantalla: `docs/evidencias/`

## Hito 2: módulo del voluntario con base de datos

El voluntario ya trabaja con datos reales (SQLite): lista y busca convocatorias, ve el detalle, postula, revisa y retira sus postulaciones y guarda su perfil. Los datos de prueba se cargan con `php artisan migrate --seed` (usuario `voluntario@voluntared.test`, clave `password`). Las otras secciones (organización, coordinador y administrador) siguen con datos de ejemplo hasta el siguiente hito.

- Modelos: `Convocatoria`, `Postulacion`, `User` (perfil). Controladores en `app/Http/Controllers/Voluntario/`.
- Evidencias: `docs/hito2/` (informe, tabla de avance, casos de prueba, capturas y video).
- Pruebas: `php artisan test`.

## Hito 3: sistema con los cuatro roles en datos reales

Los cuatro tipos de usuario trabajan con la base de datos. Flujo completo: la organización se registra con su RUC, el administrador la valida, la organización publica convocatorias, el voluntario postula, el coordinador aprueba y registra la asistencia con horas, y el voluntario obtiene su constancia.

| Rol | Correo de prueba (clave `password`) | Qué puede hacer |
|---|---|---|
| Administrador | admin@voluntared.test | Validar organizaciones y administrar habilidades |
| Organización | organizacion@voluntared.test | Publicar, editar y cerrar convocatorias |
| Coordinador | coordinador@voluntared.test | Aprobar o rechazar postulaciones y registrar asistencia |
| Voluntario | voluntario@voluntared.test | Buscar, postular, ver constancias y editar su perfil |

- Base de datos: `database/script.sql` (estructura y datos de prueba) o `php artisan migrate:fresh --seed`.
- Evidencias: `docs/hito3/` (informe, tabla de avance, pruebas, errores, plan y capturas).
- Pruebas: `php artisan test` (30 pruebas).

## Integrantes
| Nombre | Usuario de GitHub |
|---|---|
| Jeanpier (código 2021210327) | JeanpierGC |
