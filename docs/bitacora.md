# Bitácora de desarrollo

Proyecto individual: Portal de Gestión de Voluntariado (VoluntaRed).
Responsable de todas las sesiones: Jeanpier (usuario de GitHub: JeanpierGC).

> Completa la columna "Tiempo" con las horas que realmente dedicaste a cada sesión.

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
|---|---|---|---|
| 02/11/2026 | Redacté el análisis de requerimientos (RF y RNF) y los diagramas UML de clases, casos de uso y secuencia del portal. | (completar) | Los primeros diagramas salían muy cargados y se cruzaban las líneas. Los simplifiqué y separé los casos de uso por rol. |
| 15/11/2026 | Creé el proyecto base con Laravel 13 y configuré el repositorio Git con la rama `main`. | (completar) | Tuve que mover el proyecto a una carpeta con nombre `proyectolp3` para que coincida con lo pedido. |
| 15/11/2026 | Agregué el campo `rol` a los usuarios (migración y seeder) y la autenticación: registro, login y logout. | (completar) | El registro solo debe permitir voluntario y organización; los otros roles los carga el seeder. |
| 15/11/2026 | Creé el middleware `VerificarRol` (alias `rol`) y las rutas por rol con prefijos `admin`, `organizacion`, `coordinador` y `voluntario`. | (completar) | Al entrar a la URL de otro rol debía salir error 403; lo resolví con `abort(403)` y una vista propia. |
| 15/11/2026 | Hice el layout común, el menú por rol y las vistas de cada módulo con datos de ejemplo en arreglos (sin base de datos). | (completar) | Tenía que mostrar los datos sin usar Eloquent; los puse como arreglos dentro de cada controlador. |
| 15/11/2026 | Definí la paleta de colores en `public/css/app.css` y la documenté en `docs/branding.md`. | (completar) | Verifiqué que el texto tuviera buen contraste sobre los fondos. |
| 15/11/2026 | Escribí las pruebas de acceso por rol, registro y validación. | (completar) | Salió el error `Call to undefined function test()` porque el proyecto usa PHPUnit y no Pest; reescribí las pruebas como clase PHPUnit. |
| 15/11/2026 | Tomé las capturas de evidencia y armé la documentación (README, matriz de navegación, guía de Git). | (completar) | Los mensajes de validación salían como `validation.required`; creé los archivos `lang/es` y agregué `novalidate` a los formularios para ver los errores del servidor. |
| 15/11/2026 | Subí el repositorio privado a GitHub, hice los pull requests de `feature/documentacion` a `develop` y de `develop` a `main`, e invité al docente. | (completar) | En PowerShell me equivoqué de carpeta y pegué dos comandos juntos; los volví a ejecutar uno por uno dentro de la carpeta del proyecto. |
| 15/11/2026 | Hito 2: creé las migraciones y los modelos Convocatoria y Postulacion, y agregué los datos del perfil al usuario. | (completar) | Tenía que evitar que un voluntario postule dos veces; lo resolví con una llave única en la base de datos y una regla en el modelo. |
| 15/11/2026 | Hito 2: hice el seeder con convocatorias de prueba y el listado con detalle y búsqueda. | (completar) | Para que las convocatorias de prueba no se venzan, calculé sus fechas con now() en el seeder. |
| 15/11/2026 | Hito 2: programé la postulación, Mis postulaciones y el retiro de postulaciones. | (completar) | Faltaba controlar cupos y convocatorias cerradas; puse las reglas en Postulacion::registrar. |
| 15/11/2026 | Hito 2: pasé el panel y el perfil del voluntario a datos reales y escribí 10 pruebas nuevas. | (completar) | Las habilidades son varias por usuario; las guardé en una columna JSON con cast a arreglo en el modelo. |
| 15/11/2026 | Hito 2: tomé las capturas, grabé el video y armé el informe de evidencias. | (completar) | El primer video salía muy corto y rápido; lo alargué para que se pueda seguir. |
| 17/11/2026 | Hito 3: agregué la validación de organizaciones, el registro con RUC y el módulo de la organización (publicar, editar y cerrar convocatorias). | (completar) | El estado de validación no se cargaba en las pruebas; lo resolví poniéndolo en la factory de usuarios. |
| 17/11/2026 | Hito 3: programé el módulo del coordinador (aprobar o rechazar postulaciones y registrar asistencia con horas). | (completar) | Había que impedir registrar asistencia antes de la fecha de la actividad; agregué la regla en el controlador. |
| 17/11/2026 | Hito 3: hice el módulo del administrador (validar organizaciones y catálogo de habilidades) y las constancias del voluntario. | (completar) | El perfil ya no podía tener habilidades fijas; ahora lee el catálogo de la base de datos. |
| 17/11/2026 | Hito 3: escribí 13 pruebas nuevas, el script.sql, grabé el video y armé el informe de evidencias. | (completar) | En el registro salía "validation.required_if"; agregué la traducción. |
| 19/11/2026 | Hito 3: agregué comentarios con parámetros y valor de retorno a los controladores y modelos, como pide la guía del hito. | (completar) | Las pruebas seguían pasando, pero revisé que ninguna ruta cambiara de comportamiento. |
| 19/11/2026 | Hito 3: dejé el informe de evidencias con el enlace al video de Drive y reenvié la invitación al docente en GitHub. | (completar) | La invitación anterior seguía pendiente; la cancelé y la volví a enviar. |
