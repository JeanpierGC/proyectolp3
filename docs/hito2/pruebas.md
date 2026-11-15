# Casos de prueba del módulo del voluntario (Hito 2)

Pruebas manuales hechas con el proyecto en ejecución y pruebas automáticas con PHPUnit (`tests/Feature/ModuloVoluntarioTest.php`).

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Ver el listado de convocatorias | Iniciar sesión como voluntario y entrar a Convocatorias | Esperado: tabla con las convocatorias abiertas de la base de datos. Obtenido: se muestran 6 abiertas y no aparece la cerrada | Aprobado |
| 2 | Buscar por texto y categoría | Escribir "Amarilis", elegir "Medio ambiente" y pulsar Buscar | Esperado: solo "Reforestación en Amarilis". Obtenido: se muestra solo esa fila | Aprobado |
| 3 | Postular con campos vacíos | Abrir una convocatoria y pulsar "Enviar postulación" sin llenar nada | Esperado: errores de validación y nada guardado. Obtenido: mensajes "El campo motivo es obligatorio" y "El campo disponibilidad es obligatorio"; no se crea registro | Aprobado |
| 4 | Postular correctamente | Escribir el motivo (más de 20 caracteres), elegir disponibilidad y enviar | Esperado: mensaje de éxito y registro nuevo en la BD. Obtenido: mensaje verde, aparece en Mis postulaciones como Pendiente y la tabla postulaciones pasa de 1 a 2 filas | Aprobado |
| 5 | Postular dos veces a la misma convocatoria | Volver a abrir la convocatoria ya postulada | Esperado: no deja postular otra vez. Obtenido: se muestra "Ya postulaste a esta convocatoria" y no hay formulario (y la prueba automática confirma el error en el servidor) | Aprobado |
| 6 | Retirar una postulación pendiente | En Mis postulaciones pulsar Retirar en la fila pendiente | Esperado: se elimina la postulación. Obtenido: mensaje "Retiraste tu postulación" y desaparece de la lista; la aprobada no tiene botón | Aprobado |
| 7 | Guardar el perfil con datos inválidos | Escribir DNI "123" y teléfono "abc", dejar lo demás vacío y guardar | Esperado: errores por cada campo. Obtenido: errores de DNI, teléfono, distrito, habilidades y disponibilidad | Aprobado |
| 8 | Guardar el perfil correctamente | Completar DNI de 8 dígitos, teléfono de 9, distrito, habilidades y disponibilidad | Esperado: mensaje de éxito y datos guardados en la BD. Obtenido: "Tu perfil se guardó correctamente" y la consulta a la tabla users muestra los datos | Aprobado |
| 9 | Entrar a una sección de otro rol | Con la sesión de voluntario abrir /admin | Esperado: error 403. Obtenido: pantalla "No tienes permiso para entrar a esta sección" | Aprobado |
| 10 | Pruebas automáticas | Ejecutar php artisan test | Esperado: todas pasan. Obtenido: 17 pruebas y 81 aserciones aprobadas | Aprobado |
