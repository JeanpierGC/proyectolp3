# Bitácora de desarrollo

Proyecto individual: Portal de Gestión de Voluntariado (VoluntaRed) – Hito 1.
Responsable de todas las sesiones: Jeanpier (usuario de GitHub: JeanpierGC).

| Fecha | Actividad realizada | Responsable | Dificultades y solución |
|---|---|---|---|
| 02/11/2026 | Redacté el análisis de requerimientos (RF y RNF) y los diagramas UML de clases, casos de uso y secuencia del portal. | Jeanpier | Los primeros diagramas salían muy cargados y se cruzaban las líneas. Los simplifiqué y separé los casos de uso por rol. |
| 15/11/2026 | Creé el proyecto base con Laravel 13 y configuré el repositorio Git con la rama `main`. | Jeanpier | Tuve que mover el proyecto a una carpeta con nombre `proyectolp3` para que coincida con lo pedido. |
| 15/11/2026 | Agregué el campo `rol` a los usuarios (migración y seeder) y la autenticación: registro, login y logout. | Jeanpier | El registro solo debe permitir voluntario y organización; los otros roles los carga el seeder. |
| 15/11/2026 | Creé el middleware `VerificarRol` (alias `rol`) y las rutas por rol con prefijos `admin`, `organizacion`, `coordinador` y `voluntario`. | Jeanpier | Al entrar a la URL de otro rol debía salir error 403; lo resolví con `abort(403)` y una vista propia. |
| 15/11/2026 | Hice el layout común, el menú por rol y las vistas de cada módulo con datos de ejemplo en arreglos (sin base de datos). | Jeanpier | Tenía que mostrar los datos sin usar Eloquent; los puse como arreglos dentro de cada controlador. |
| 15/11/2026 | Definí la paleta de colores en `public/css/app.css` y la documenté en `docs/branding.md`. | Jeanpier | Verifiqué que el texto tuviera buen contraste sobre los fondos. |
| 15/11/2026 | Escribí las pruebas de acceso por rol, registro y validación. | Jeanpier | Salió el error `Call to undefined function test()` porque el proyecto usa PHPUnit y no Pest; reescribí las pruebas como clase PHPUnit. |
| 15/11/2026 | Tomé las capturas de evidencia y armé la documentación (README, matriz de navegación, guía de Git). | Jeanpier | Los mensajes de validación salían como `validation.required`; creé los archivos `lang/es` y agregué `novalidate` a los formularios para ver los errores del servidor. |
| 15/11/2026 | Subí el repositorio privado a GitHub, hice los pull requests de `feature/documentacion` a `develop` y de `develop` a `main`, e invité al docente. | Jeanpier | En PowerShell me equivoqué de carpeta y pegué dos comandos juntos; los volví a ejecutar uno por uno dentro de la carpeta del proyecto. |
