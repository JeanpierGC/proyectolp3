# Guía de Git para el Hito 1

El hito pide: mínimo 10 commits con mensajes descriptivos, commits de **cada integrante** con su usuario de GitHub, ramas (`main`, `develop`, `feature/...`) y al menos un pull request integrado.

## Configuración (cada integrante, una sola vez, en su computadora)
```
git config --global user.name "Tu nombre"
git config --global user.email "tu-correo-de-github@correo.com"
```

## Primera subida (la hace un integrante)
```
git init
git add .
git commit -m "chore: proyecto base de Laravel con autenticación"
git branch -M main
git remote add origin https://github.com/USUARIO/voluntared.git
git push -u origin main
git checkout -b develop
git push -u origin develop
```
Antes del primer `git add`, revisa que `vendor/`, `node_modules/` y `.env` **no** aparezcan (ya están en `.gitignore`). Se sube `.env.example`.

## Trabajo por ramas (cada integrante en su parte)
```
git checkout develop
git pull
git checkout -b feature/vistas-voluntario
# ...trabajar...
git add .
git commit -m "feat: agrega formulario de perfil del voluntario"
git push -u origin feature/vistas-voluntario
```
Luego, en GitHub: **Compare & pull request** hacia `develop`, otro integrante lo revisa y hace **Merge**.

## Formato de mensajes
`tipo: descripción` con tipos `feat`, `fix`, `style`, `docs`, `chore`, `test`. Ejemplos:
`feat: agrega formulario de login`, `style: aplica paleta de colores`, `docs: actualiza bitácora`.

## Sugerencia para repartir el trabajo (editar según su grupo)
| Parte | Archivos principales |
|---|---|
| Autenticación | `app/Http/Controllers/Auth/`, `resources/views/auth/` |
| Roles y rutas protegidas | `app/Http/Middleware/VerificarRol.php`, `routes/web.php` |
| Vistas de voluntario y organización | `resources/views/voluntario/`, `resources/views/organizacion/` |
| Vistas de coordinador y administrador | `resources/views/coordinador/`, `resources/views/admin/` |
| Colores y layout | `public/css/app.css`, `resources/views/layouts/`, `docs/branding.md` |
| Documentación y evidencias | `README.md`, `docs/` |

## Entrega
1. GitHub → **New repository** → visibilidad **Private**.
2. **Settings → Collaborators → Add people** → `omar.sulca@udh.edu.pe`.
3. Abre el repositorio en una ventana de incógnito: debe pedir iniciar sesión o decir que no existe.
