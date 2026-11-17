-- VoluntaRed · script de base de datos (SQLite) · Hito 3
-- Estructura de todas las tablas y datos de prueba del proyecto.
-- Se genera con: php artisan migrate:fresh --seed
-- Las contraseñas de los usuarios de prueba están encriptadas (bcrypt); la clave de prueba es "password".

CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "convocatorias" ("id" integer primary key autoincrement not null, "organizacion_id" integer not null, "titulo" varchar not null, "descripcion" text not null, "categoria" varchar not null, "lugar" varchar not null, "fecha" date not null, "cupos" integer not null, "estado" varchar not null default 'abierta', "created_at" datetime, "updated_at" datetime, foreign key("organizacion_id") references "users"("id") on delete cascade);

CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" varchar not null, "queue" varchar not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

CREATE TABLE "habilidades" ("id" integer primary key autoincrement not null, "nombre" varchar not null, "categoria" varchar not null, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

CREATE TABLE "postulaciones" ("id" integer primary key autoincrement not null, "convocatoria_id" integer not null, "user_id" integer not null, "motivo" text not null, "disponibilidad" varchar not null, "estado" varchar not null default 'pendiente', "created_at" datetime, "updated_at" datetime, "asistio" tinyint(1), "horas" integer, foreign key("convocatoria_id") references "convocatorias"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "rol" varchar not null default 'voluntario', "dni" varchar, "telefono" varchar, "distrito" varchar, "habilidades" text, "disponibilidad" varchar, "ruc" varchar, "estado_validacion" varchar not null default 'validada');

CREATE INDEX "cache_expiration_index" on "cache" ("expiration");

CREATE INDEX "cache_locks_expiration_index" on "cache_locks" ("expiration");

CREATE INDEX "failed_jobs_connection_queue_failed_at_index" on "failed_jobs" ("connection", "queue", "failed_at");

CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs" ("uuid");

CREATE UNIQUE INDEX "habilidades_nombre_unique" on "habilidades" ("nombre");

CREATE INDEX "jobs_queue_index" on "jobs" ("queue");

CREATE UNIQUE INDEX "postulaciones_convocatoria_id_user_id_unique" on "postulaciones" ("convocatoria_id", "user_id");

CREATE INDEX "sessions_last_activity_index" on "sessions" ("last_activity");

CREATE INDEX "sessions_user_id_index" on "sessions" ("user_id");

CREATE UNIQUE INDEX "users_email_unique" on "users" ("email");

INSERT INTO migrations (id, migration, batch) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO migrations (id, migration, batch) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO migrations (id, migration, batch) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO migrations (id, migration, batch) VALUES (4, '2026_11_02_000000_add_rol_to_users_table', 1);
INSERT INTO migrations (id, migration, batch) VALUES (5, '2026_11_15_100000_create_convocatorias_table', 1);
INSERT INTO migrations (id, migration, batch) VALUES (6, '2026_11_15_100100_add_perfil_to_users_table', 1);
INSERT INTO migrations (id, migration, batch) VALUES (7, '2026_11_17_100000_hito3_organizacion_asistencia_habilidades', 1);

INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (1, 'Admin VoluntaRed', 'admin@voluntared.test', NULL, '$2y$12$8LCEHdC34WGqreJEuZrNj.k/D98frVMuwDajoCQGLEr77tIX5EJoe', NULL, '2026-11-17 20:57:24', '2026-11-17 20:57:24', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, 'validada');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (2, 'ONG Huallaga Limpio', 'organizacion@voluntared.test', NULL, '$2y$12$5zUvTRwAAyVAi.GzTGeyQuOpOY99tKJ4BcnBDqd7zaAzG9e/ItXZ2', NULL, '2026-11-17 20:57:24', '2026-11-17 20:57:24', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20601234567', 'validada');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (3, 'Carlos Coordinador', 'coordinador@voluntared.test', NULL, '$2y$12$/Wj3kLgRfrPLXm2qdqsR5uxoG0fRSe0du29y0srKVNoXD6Hbe3rgG', NULL, '2026-11-17 20:57:24', '2026-11-17 20:57:24', 'coordinador', NULL, NULL, NULL, NULL, NULL, NULL, 'validada');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (4, 'Lucia Voluntaria', 'voluntario@voluntared.test', NULL, '$2y$12$f.Ap.Q7H14sHB5fCvDcSCudH113SPMAKCh2FfYXSfm.hUyNtE8za2', NULL, '2026-11-17 20:57:24', '2026-11-17 20:57:24', 'voluntario', NULL, NULL, NULL, NULL, NULL, NULL, 'validada');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (5, 'Asociación Amarilis Verde', 'amarilis@voluntared.test', NULL, '$2y$12$3jqORu17LRqCh4wJBPtSL.aJP2orGX2YqsfqLjoBAm6kVSZJPJIMa', NULL, '2026-11-17 20:57:25', '2026-11-17 20:57:25', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20609876543', 'validada');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (6, 'Olla Común Esperanza', 'olla@voluntared.test', NULL, '$2y$12$kcT86rwbqprajGpE1S7TpOVOsQK7u2WpW5ZpcdSfVU6Maen64j4uC', NULL, '2026-11-17 20:57:25', '2026-11-17 20:57:25', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20607418529', 'validada');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (7, 'Grupo Juvenil San Pedro', 'sanpedro@voluntared.test', NULL, '$2y$12$GKXKB9c1mhJyNwIVOnImqOoar0y4.TK0/bkBJwRvd.IRXHkBJ8B/q', NULL, '2026-11-17 20:57:25', '2026-11-17 20:57:25', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20604561230', 'pendiente');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (8, 'Colectivo Pillco Verde', 'pillco@voluntared.test', NULL, '$2y$12$ylLfp0S.KIEGrIAMRF8rN.VOjc/BaHazJgaN2rA8KPvj2532gz6vO', NULL, '2026-11-17 20:57:25', '2026-11-17 20:57:25', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20605550011', 'pendiente');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (9, 'Rosa Cóndor Díaz', 'rosa@voluntared.test', NULL, '$2y$12$HqxNU555UNX87r6O7YrJtuRJspqek7DcjY7W4yNxXWyHiTufJmx2O', NULL, '2026-11-17 20:57:26', '2026-11-17 20:57:26', 'voluntario', '73456789', '987654320', 'Huánuco', '["Ense\u00f1anza"]', 'Tardes', NULL, 'validada');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion) VALUES (10, 'Miguel Torres Alva', 'miguel@voluntared.test', NULL, '$2y$12$EWzjW42wNPge/qJOMFqyA.mRaHwPcJFrkSQ/VY61bn6XFE2bdJpy2', NULL, '2026-11-17 20:57:26', '2026-11-17 20:57:26', 'voluntario', '72345678', '987654321', 'Huánuco', '["Ense\u00f1anza"]', 'Tardes', NULL, 'validada');

INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (1, 2, 'Limpieza del río Huallaga', 'Jornada de recojo de residuos en la ribera. Se entregan guantes y bolsas; traer ropa cómoda y gorra.', 'Medio ambiente', 'Ribera del río Huallaga, Huánuco', '2026-11-23 00:00:00', 30, 'abierta', '2026-11-17 20:57:25', '2026-11-17 20:57:25');
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (2, 5, 'Reforestación en Amarilis', 'Siembra de plantones nativos con apoyo de la municipalidad. Se necesita gente para cargar agua y plantones.', 'Medio ambiente', 'Cerro de Amarilis', '2026-11-30 00:00:00', 32, 'abierta', '2026-11-17 20:57:25', '2026-11-17 20:57:25');
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (3, 6, 'Apoyo en olla común', 'Ayuda en la preparación y reparto de almuerzos para familias del sector. Se empieza a las 9 de la mañana.', 'Ayuda social', 'Pillco Marca', '2026-12-07 00:00:00', 10, 'abierta', '2026-11-17 20:57:25', '2026-11-17 20:57:25');
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (4, 2, 'Reforzamiento escolar para niños', 'Clases de refuerzo de matemática y comunicación para primaria, dos horas por sesión.', 'Educación', 'I.E. San Luis Gonzaga, Huánuco', '2026-11-26 00:00:00', 12, 'abierta', '2026-11-17 20:57:25', '2026-11-17 20:57:25');
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (5, 6, 'Campaña de salud en Las Moras', 'Apoyo en registro de pacientes y orientación en la campaña de salud preventiva.', 'Salud', 'Posta de Las Moras', '2026-12-03 00:00:00', 15, 'abierta', '2026-11-17 20:57:25', '2026-11-17 20:57:25');
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (6, 5, 'Pintado de la plaza del barrio', 'Pintado de bancas y juegos de la plaza. Quedan pocos cupos.', 'Ayuda social', 'Plaza de Paucarbamba', '2026-11-20 00:00:00', 2, 'abierta', '2026-11-17 20:57:25', '2026-11-17 20:57:25');
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (7, 2, 'Maratón de lectura (cerrada)', 'Convocatoria cerrada por la organización.', 'Educación', 'Biblioteca municipal', '2026-11-22 00:00:00', 10, 'cerrada', '2026-11-17 20:57:25', '2026-11-17 20:57:25');
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (8, 6, 'Campaña de abrigo (finalizada)', 'Entrega de abrigo a familias de zonas altas.', 'Ayuda social', 'Ambo', '2026-11-07 00:00:00', 20, 'finalizada', '2026-11-17 20:57:26', '2026-11-17 20:57:26');
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at) VALUES (9, 2, 'Taller de reciclaje (hoy)', 'Taller para enseñar a separar residuos a las familias del centro.', 'Medio ambiente', 'Plaza de Armas de Huánuco', '2026-11-17 00:00:00', 15, 'abierta', '2026-11-17 20:57:26', '2026-11-17 20:57:26');

INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas) VALUES (1, 1, 4, 'Vivo cerca del río y quiero ayudar a mantenerlo limpio.', 'Fines de semana', 'aprobada', '2026-11-17 20:57:25', '2026-11-17 20:57:25', NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas) VALUES (2, 2, 9, 'Quiero participar y aportar con mi tiempo libre.', 'Tardes', 'pendiente', '2026-11-17 20:57:26', '2026-11-17 20:57:26', NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas) VALUES (3, 4, 9, 'Quiero participar y aportar con mi tiempo libre.', 'Tardes', 'pendiente', '2026-11-17 20:57:26', '2026-11-17 20:57:26', NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas) VALUES (4, 2, 10, 'Quiero participar y aportar con mi tiempo libre.', 'Tardes', 'pendiente', '2026-11-17 20:57:26', '2026-11-17 20:57:26', NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas) VALUES (5, 4, 10, 'Quiero participar y aportar con mi tiempo libre.', 'Tardes', 'pendiente', '2026-11-17 20:57:26', '2026-11-17 20:57:26', NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas) VALUES (6, 8, 4, 'Quiero ayudar a las familias con frío.', 'Fines de semana', 'aprobada', '2026-11-17 20:57:26', '2026-11-17 20:57:26', 1, 6);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas) VALUES (7, 9, 9, 'Me interesa cuidar el ambiente.', 'Mañanas', 'aprobada', '2026-11-17 20:57:26', '2026-11-17 20:57:26', NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas) VALUES (8, 9, 10, 'Me interesa cuidar el ambiente.', 'Mañanas', 'aprobada', '2026-11-17 20:57:26', '2026-11-17 20:57:26', NULL, NULL);

INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (1, 'Primeros auxilios', 'Salud', '2026-11-17 20:57:26', '2026-11-17 20:57:26');
INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (2, 'Enseñanza', 'Educación', '2026-11-17 20:57:26', '2026-11-17 20:57:26');
INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (3, 'Reforestación', 'Medio ambiente', '2026-11-17 20:57:26', '2026-11-17 20:57:26');
INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (4, 'Fotografía', 'Comunicación', '2026-11-17 20:57:26', '2026-11-17 20:57:26');
INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (5, 'Cocina', 'Otros', '2026-11-17 20:57:26', '2026-11-17 20:57:26');
