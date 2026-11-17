# Casos de prueba (Hito 3)

Pruebas manuales ejecutadas con el proyecto en funcionamiento (recorrido de los cuatro roles) y pruebas automáticas con PHPUnit (`tests/Feature`).

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Registrar una organización sin RUC | En Registrarse elegir Organización, completar todo menos el RUC y enviar | Esperado: error de validación y no crea el usuario. Obtenido: "El RUC es obligatorio para las organizaciones." | Aprobado |
| 2 | Organización pendiente no puede publicar | Registrar la organización con RUC y abrir "Publicar convocatoria" | Esperado: queda pendiente y se avisa que no puede publicar. Obtenido: panel con aviso "estado pendiente" y formulario con aviso de no validada | Aprobado |
| 3 | Administrador valida una organización | Entrar como administrador, Organizaciones, pulsar Validar en la organización pendiente | Esperado: pasa a Validada. Obtenido: mensaje de éxito y la consulta a la base de datos muestra estado_validacion = validada | Aprobado |
| 4 | Catálogo de habilidades: error y duplicado | Enviar el formulario vacío y luego repetir una habilidad existente (Cocina) | Esperado: errores de validación. Obtenido: errores de nombre y categoría, y "Esa habilidad ya existe en el catálogo." | Aprobado |
| 5 | Organización publica una convocatoria | Enviar el formulario vacío (errores) y luego llenarlo con fecha futura | Esperado: error y luego mensaje de éxito con registro en la base de datos. Obtenido: 6 errores y después "fue publicada"; aparece como Abierta con 25 cupos | Aprobado |
| 6 | Voluntario ve y postula a la convocatoria nueva | Entrar como voluntaria, abrir la convocatoria nueva y postular | Esperado: aparece en el listado y la postulación queda pendiente. Obtenido: la convocatoria aparece con 25 cupos y la postulación se registra | Aprobado |
| 7 | Coordinador aprueba una postulación | Postulaciones, filtrar pendientes y pulsar Aprobar en la de Lucía | Esperado: estado Aprobada. Obtenido: mensaje de éxito y la base de datos pasa de pendiente a aprobada | Aprobado |
| 8 | Registrar asistencia sin horas | Abrir el Taller de reciclaje, marcar a Rosa y guardar sin horas | Esperado: error y no finaliza. Obtenido: "Indica las horas de cada voluntario que asistió." | Aprobado |
| 9 | Registrar asistencia con horas | Marcar a Rosa, escribir 4 horas y guardar | Esperado: guarda y finaliza la actividad. Obtenido: mensaje de éxito; la base de datos muestra asistio = 1, horas = 4 y la actividad finalizada | Aprobado |
| 10 | Voluntaria ve su constancia | Entrar como Rosa, Constancias, Ver constancia | Esperado: constancia con nombre, actividad y 4 horas. Obtenido: hoja de constancia lista para imprimir | Aprobado |
| 11 | Acceso a otro rol | Con la sesión de Rosa (voluntaria) abrir /admin | Esperado: error 403. Obtenido: pantalla "acceso denegado" | Aprobado |
| 12 | Pruebas automáticas | Ejecutar php artisan test | Esperado: todas pasan. Obtenido: 30 pruebas y 149 aserciones aprobadas | Aprobado |
