# Matriz de navegación

Marca **Sí** si el tipo de usuario puede entrar. Cuando no puede, el sistema responde **403** (o lo redirige al login si no inició sesión). Las rutas están protegidas con middleware, no solo ocultando el enlace en el menú.

| Ruta | Vista | Invitado | Voluntario | Organización | Coordinador | Administrador |
|---|---|:-:|:-:|:-:|:-:|:-:|
| `/` | `inicio` (bienvenida) | Sí | Sí | Sí | Sí | Sí |
| `/login` | `auth/login` | Sí | Redirige al panel | Redirige al panel | Redirige al panel | Redirige al panel |
| `/registro` | `auth/registro` | Sí | Redirige al panel | Redirige al panel | Redirige al panel | Redirige al panel |
| `/dashboard` | (redirige al panel del rol) | Login | Sí | Sí | Sí | Sí |
| `/voluntario` | `voluntario/dashboard` | Login | **Sí** | 403 | 403 | 403 |
| `/voluntario/convocatorias` | `voluntario/convocatorias` (tabla) | Login | **Sí** | 403 | 403 | 403 |
| `/voluntario/perfil` | `voluntario/perfil` (formulario) | Login | **Sí** | 403 | 403 | 403 |
| `/organizacion` | `organizacion/dashboard` | Login | 403 | **Sí** | 403 | 403 |
| `/organizacion/convocatorias` | `organizacion/convocatorias` (tabla) | Login | 403 | **Sí** | 403 | 403 |
| `/organizacion/convocatorias/nueva` | `organizacion/crear` (formulario) | Login | 403 | **Sí** | 403 | 403 |
| `/coordinador` | `coordinador/dashboard` | Login | 403 | 403 | **Sí** | 403 |
| `/coordinador/postulaciones` | `coordinador/postulaciones` (tabla) | Login | 403 | 403 | **Sí** | 403 |
| `/coordinador/asistencia` | `coordinador/asistencia` (formulario + tabla) | Login | 403 | 403 | **Sí** | 403 |
| `/admin` | `admin/dashboard` | Login | 403 | 403 | 403 | **Sí** |
| `/admin/organizaciones` | `admin/organizaciones` (tabla) | Login | 403 | 403 | 403 | **Sí** |
| `/admin/habilidades` | `admin/habilidades` (formulario + tabla) | Login | 403 | 403 | 403 | **Sí** |

## Menú que ve cada tipo de usuario

| Tipo | Opciones del menú |
|---|---|
| Invitado (`@guest`) | Inicio, Iniciar sesión, Registrarse |
| Voluntario | Inicio, Panel, Convocatorias, Mi perfil, Cerrar sesión |
| Organización | Inicio, Panel, Mis convocatorias, Publicar convocatoria, Cerrar sesión |
| Coordinador | Inicio, Panel, Postulaciones, Asistencia, Cerrar sesión |
| Administrador | Inicio, Panel, Organizaciones, Habilidades, Cerrar sesión |

La protección está en `routes/web.php` (middleware `auth`, `guest` y `rol:...`) y en `app/Http/Middleware/VerificarRol.php`. Las pruebas automáticas que lo comprueban están en `tests/Feature/AccesoPorRolTest.php`.
