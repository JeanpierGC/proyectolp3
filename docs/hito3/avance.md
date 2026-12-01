# Tabla de avance (Hito 3)

Proyecto individual: Portal de Gestión de Voluntariado (VoluntaRed). Los pesos suman 100 %.

| Funcionalidad | Peso | Cumplimiento | Aporte | Commit o PR |
|---|---|---|---|---|
| Registro, inicio de sesión y control de acceso por rol (4 roles) | 10% | 100% | 10.00% | Hito 1 (feature/autenticacion); 3f78632 (RUC) |
| Voluntario: convocatorias, búsqueda, postular, mis postulaciones, retirar, perfil y panel | 20% | 100% | 20.00% | Hito 2: 9220f45, 1908f6b, d9e48a2, 605659a |
| Organización: publicar, editar y cerrar convocatorias, y panel real | 14% | 100% | 14.00% | 9aedc1a |
| Coordinador: evaluar (aprobar/rechazar) postulaciones | 10% | 100% | 10.00% | adda531 |
| Coordinador: registrar asistencia y horas, y finalizar la actividad | 8% | 100% | 8.00% | adda531 |
| Administrador: validar o rechazar organizaciones y panel real | 8% | 100% | 8.00% | 87a2e70 |
| Administrador: catálogo de habilidades (agregar/eliminar) usado en el perfil | 5% | 100% | 5.00% | 87a2e70 |
| Constancias del voluntario con horas acumuladas | 7% | 75% | 5.25% | 34f5e07 |
| Notificaciones al voluntario | 5% | 0% | 0.00% | Ninguno |
| Reportes del administrador | 6% | 0% | 0.00% | Ninguno |
| Registro de coordinadores por la organización | 4% | 0% | 0.00% | Ninguno |
| Recuperación de contraseña y perfil de la organización | 3% | 0% | 0.00% | Ninguno |
| **Total** | 100% |  | **Avance: 80.25 %** |  |

**Justificación de los cumplimientos parciales**

- *Constancias (75 %):* funciona de extremo a extremo (se genera al registrar la asistencia, muestra las horas y se imprime o guarda como PDF desde el navegador), pero todavía no se genera un archivo PDF desde el servidor ni se envía por correo.
- Las funcionalidades en 0 % no tienen código en el repositorio y no se cuentan.

**Cálculo:** avance = suma de (peso × cumplimiento) = 10 + 20 + 14 + 10 + 8 + 8 + 5 + 5.25 = **80.25 %**.

Cada funcionalidad contada como completa funciona con datos reales de la base de datos, valida lo que se escribe, no presenta errores en su flujo principal (comprobado con las pruebas automáticas y el recorrido del video) y tiene su captura en `docs/hito3/capturas/`.
