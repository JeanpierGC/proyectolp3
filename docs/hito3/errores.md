# Registro de errores corregidos (Hito 3)

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | En un clon nuevo el sitio daba error 500: "Please provide a valid cache path" | Al clonar el repositorio en una carpeta nueva y abrir el sitio (prueba de entrega del Hito 2) | Git no sube carpetas vacías y faltaban storage/framework/views, sessions y tests/Unit. Se agregaron los .gitignore de esas carpetas y tests/Unit | 3dba545 |
| 2 | El mensaje de validación del RUC salía como "validation.required_if" | Al mirar las capturas del registro de una organización sin RUC | Faltaba la traducción de la regla required_if en lang/es/validation.php. Se agregó la traducción y un mensaje propio para el RUC | 4ee1563 |
| 3 | Dos pruebas fallaban con "Tu organización aún no fue validada" | Al ejecutar php artisan test después de agregar la validación de organizaciones | El usuario creado por la factory no traía estado_validacion en memoria (el valor por defecto solo existe en la base de datos). Se puso el valor en UserFactory | e810c93 |
| 4 | La prueba de guardar el perfil falló al usar el catálogo de habilidades | Al ejecutar php artisan test luego de que el perfil empezó a leer las habilidades de la tabla habilidades | La prueba mandaba habilidades que ya no existían en el catálogo. Se creó el catálogo dentro de la prueba | 87a2e70 |
