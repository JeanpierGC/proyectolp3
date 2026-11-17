# Tabla de avance del módulo del voluntario (Hito 2)

Proyecto individual. Estado al 15/11/2026.

| Funcionalidad del módulo | Estado | Commit o pull request | Observaciones |
|---|---|---|---|
| Modelos y migraciones (convocatorias, postulaciones, perfil) | Completada | a38b180 | Tablas con llaves foráneas y restricción para no postular dos veces |
| Datos de prueba (seeder) | Completada | 1acc597 | 6 convocatorias abiertas, 1 cerrada y 1 postulación aprobada |
| Listado y detalle de convocatorias | Completada | 9220f45 | Datos reales de la base de datos; busca por texto y categoría |
| Postular a una convocatoria | Completada | 1908f6b | Valida el formulario y las reglas (duplicado, cerrada, sin cupos) |
| Mis postulaciones y retirar postulación | Completada | 1908f6b | Solo se retiran las pendientes y solo las del propio usuario |
| Panel del voluntario con cifras reales | Completada | d9e48a2 | Los números salen de consultas en el modelo |
| Perfil del voluntario guardado en la BD | Completada | 605659a | Valida DNI de 8 dígitos y teléfono de 9; DNI único |
| Pruebas automáticas del módulo | Completada | 40d37e4 | 10 pruebas nuevas, 17 en total, todas aprobadas |
| Módulos de organización, coordinador y administrador con datos reales | Pendiente | Ninguno | Se hará en el siguiente hito; por ahora siguen con datos de ejemplo |
| Constancias y registro de asistencia | Pendiente | Ninguno | No forma parte de este hito |
