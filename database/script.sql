-- VoluntaRed · script de base de datos (SQLite) · Hito final
-- Estructura de todas las tablas y datos de prueba del proyecto.
-- Se genera con: php artisan migrate:fresh --seed
-- Las contraseñas de los usuarios de prueba están encriptadas (bcrypt); la clave de prueba es "password".

CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "convocatorias" ("id" integer primary key autoincrement not null, "organizacion_id" integer not null, "titulo" varchar not null, "descripcion" text not null, "categoria" varchar not null, "lugar" varchar not null, "fecha" date not null, "cupos" integer not null, "estado" varchar not null default ('abierta'), "created_at" datetime, "updated_at" datetime, "coordinador_id" integer, foreign key("organizacion_id") references "users"("id") on delete cascade on update no action, foreign key("coordinador_id") references "users"("id") on delete set null);

CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" varchar not null, "queue" varchar not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

CREATE TABLE "habilidades" ("id" integer primary key autoincrement not null, "nombre" varchar not null, "categoria" varchar not null, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

CREATE TABLE "notificaciones" ("id" integer primary key autoincrement not null, "user_id" integer not null, "mensaje" varchar not null, "leida" tinyint(1) not null default '0', "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

CREATE TABLE "postulaciones" ("id" integer primary key autoincrement not null, "convocatoria_id" integer not null, "user_id" integer not null, "motivo" text not null, "disponibilidad" varchar not null, "estado" varchar not null default 'pendiente', "created_at" datetime, "updated_at" datetime, "asistio" tinyint(1), "horas" integer, "codigo_constancia" varchar, foreign key("convocatoria_id") references "convocatorias"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "rol" varchar not null default ('voluntario'), "dni" varchar, "telefono" varchar, "distrito" varchar, "habilidades" text, "disponibilidad" varchar, "ruc" varchar, "estado_validacion" varchar not null default ('validada'), "organizacion_id" integer, "descripcion" text, foreign key("organizacion_id") references "users"("id") on delete set null);

CREATE INDEX "cache_expiration_index" on "cache" ("expiration");

CREATE INDEX "cache_locks_expiration_index" on "cache_locks" ("expiration");

CREATE INDEX "failed_jobs_connection_queue_failed_at_index" on "failed_jobs" ("connection", "queue", "failed_at");

CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs" ("uuid");

CREATE UNIQUE INDEX "habilidades_nombre_unique" on "habilidades" ("nombre");

CREATE INDEX "jobs_queue_index" on "jobs" ("queue");

CREATE UNIQUE INDEX "postulaciones_codigo_constancia_unique" on "postulaciones" ("codigo_constancia");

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
INSERT INTO migrations (id, migration, batch) VALUES (8, '2026_12_01_100000_hito_final_notificaciones_coordinadores', 1);

INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (1, 'Admin VoluntaRed', 'admin@voluntared.test', NULL, '$2y$12$9FFBcni0T5TudB1OTDXIbuEAspKOioJa6avGLQBCzgAWPXhCIu7X.', NULL, '2026-12-01 17:37:11', '2026-12-01 17:37:11', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, 'validada', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (2, 'ONG Huallaga Limpio', 'organizacion@voluntared.test', NULL, '$2y$12$b3n6hc/A9/n7PwatAsXwduNyIkoFGlBElNPHkOCCoWVMWAUgjYWfS', NULL, '2026-12-01 17:37:11', '2026-12-01 17:37:11', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20601234567', 'validada', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (3, 'Lucia Voluntaria', 'voluntario@voluntared.test', NULL, '$2y$12$g.dc0kn1UlkKdeI4vH/dnesL6ldtOqSNaL9YX0zag.FrcqR9l6H1e', NULL, '2026-12-01 17:37:11', '2026-12-01 17:37:11', 'voluntario', NULL, NULL, NULL, NULL, NULL, NULL, 'validada', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (4, 'Asociación Amarilis Verde', 'amarilis@voluntared.test', NULL, '$2y$12$VGBhso8RnNTG2dtJMF3Rku1QnkRv217/QxPqwC91koPPROGdzsPMK', NULL, '2026-12-01 17:37:11', '2026-12-01 17:37:11', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20609876543', 'validada', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (5, 'Olla Común Esperanza', 'olla@voluntared.test', NULL, '$2y$12$DHyt6GmWU3lxYbB4afLNSuxQqVYZ5Pew9DDaLl6skOOBNjQdgBIGK', NULL, '2026-12-01 17:37:12', '2026-12-01 17:37:12', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20607418529', 'validada', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (6, 'Grupo Juvenil San Pedro', 'sanpedro@voluntared.test', NULL, '$2y$12$pAYuKm5MIn64XvoCmwaHvuZ.MgnrskCZ.UlyXtOOv/FOIXSaSgiRO', NULL, '2026-12-01 17:37:12', '2026-12-01 17:37:12', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20604561230', 'pendiente', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (7, 'Colectivo Pillco Verde', 'pillco@voluntared.test', NULL, '$2y$12$VP9tRmWe4yx9kY4OI9hwtu6uognVTXypFwSB1qtC0w0PFBVqdb4iK', NULL, '2026-12-01 17:37:12', '2026-12-01 17:37:12', 'organizacion', NULL, NULL, NULL, NULL, NULL, '20605550011', 'pendiente', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (8, 'Rosa Cóndor Díaz', 'rosa@voluntared.test', NULL, '$2y$12$n.o/F.eD/9Ajct8knrGBv.p9Hg0DVVYOl7Ofns9P1jSSv8MGbTVHi', NULL, '2026-12-01 17:37:12', '2026-12-01 17:37:12', 'voluntario', '73456789', '987654320', 'Huánuco', '["Ense\u00f1anza"]', 'Tardes', NULL, 'validada', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (9, 'Miguel Torres Alva', 'miguel@voluntared.test', NULL, '$2y$12$YxJbQBIIF9CDs6GzR6fa6.NjSZmo55ugkSCjbxkDO106rTisJnyb2', NULL, '2026-12-01 17:37:13', '2026-12-01 17:37:13', 'voluntario', '72345678', '987654321', 'Huánuco', '["Ense\u00f1anza"]', 'Tardes', NULL, 'validada', NULL, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (10, 'Carlos Coordinador', 'coordinador@voluntared.test', NULL, '$2y$12$TcV5Eb59H4WeJpdF9xjLqeSf.kvXca1gYApZmAgEn97WPsPiC/oNG', NULL, '2026-12-01 17:37:13', '2026-12-01 17:37:13', 'coordinador', NULL, NULL, NULL, NULL, NULL, NULL, 'validada', 2, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (11, 'Coordinadora de Asociación Amarilis Verde', 'coordinadora.amarilis@voluntared.test', NULL, '$2y$12$.zsQW0foBWzISDZIhZygYuY/AvYYC/peVM5xy1uixxGds8S/9QXp.', NULL, '2026-12-01 17:37:13', '2026-12-01 17:37:13', 'coordinador', NULL, NULL, NULL, NULL, NULL, NULL, 'validada', 4, NULL);
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, dni, telefono, distrito, habilidades, disponibilidad, ruc, estado_validacion, organizacion_id, descripcion) VALUES (12, 'Coordinadora de Olla Común Esperanza', 'coordinadora.olla@voluntared.test', NULL, '$2y$12$9JOO4oPDP6hSBeqxLs1jR.dImEm8b6AQpYI8R4GxzKd0gz1SIFvN6', NULL, '2026-12-01 17:37:13', '2026-12-01 17:37:13', 'coordinador', NULL, NULL, NULL, NULL, NULL, NULL, 'validada', 5, NULL);

INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (1, 2, 'Limpieza del río Huallaga', 'Jornada de recojo de residuos en la ribera. Se entregan guantes y bolsas; traer ropa cómoda y gorra.', 'Medio ambiente', 'Ribera del río Huallaga, Huánuco', '2026-12-07 00:00:00', 30, 'abierta', '2026-12-01 17:37:12', '2026-12-01 17:37:13', 10);
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (2, 4, 'Reforestación en Amarilis', 'Siembra de plantones nativos con apoyo de la municipalidad. Se necesita gente para cargar agua y plantones.', 'Medio ambiente', 'Cerro de Amarilis', '2026-12-14 00:00:00', 32, 'abierta', '2026-12-01 17:37:12', '2026-12-01 17:37:13', 11);
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (3, 5, 'Apoyo en olla común', 'Ayuda en la preparación y reparto de almuerzos para familias del sector. Se empieza a las 9 de la mañana.', 'Ayuda social', 'Pillco Marca', '2026-12-21 00:00:00', 10, 'abierta', '2026-12-01 17:37:12', '2026-12-01 17:37:13', 12);
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (4, 2, 'Reforzamiento escolar para niños', 'Clases de refuerzo de matemática y comunicación para primaria, dos horas por sesión.', 'Educación', 'I.E. San Luis Gonzaga, Huánuco', '2026-12-10 00:00:00', 12, 'abierta', '2026-12-01 17:37:12', '2026-12-01 17:37:13', 10);
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (5, 5, 'Campaña de salud en Las Moras', 'Apoyo en registro de pacientes y orientación en la campaña de salud preventiva.', 'Salud', 'Posta de Las Moras', '2026-12-17 00:00:00', 15, 'abierta', '2026-12-01 17:37:12', '2026-12-01 17:37:13', 12);
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (6, 4, 'Pintado de la plaza del barrio', 'Pintado de bancas y juegos de la plaza. Quedan pocos cupos.', 'Ayuda social', 'Plaza de Paucarbamba', '2026-12-04 00:00:00', 2, 'abierta', '2026-12-01 17:37:12', '2026-12-01 17:37:13', 11);
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (7, 2, 'Maratón de lectura (cerrada)', 'Convocatoria cerrada por la organización.', 'Educación', 'Biblioteca municipal', '2026-12-06 00:00:00', 10, 'cerrada', '2026-12-01 17:37:12', '2026-12-01 17:37:13', 10);
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (8, 5, 'Campaña de abrigo (finalizada)', 'Entrega de abrigo a familias de zonas altas.', 'Ayuda social', 'Ambo', '2026-11-21 00:00:00', 20, 'finalizada', '2026-12-01 17:37:13', '2026-12-01 17:37:13', 12);
INSERT INTO convocatorias (id, organizacion_id, titulo, descripcion, categoria, lugar, fecha, cupos, estado, created_at, updated_at, coordinador_id) VALUES (9, 2, 'Taller de reciclaje (hoy)', 'Taller para enseñar a separar residuos a las familias del centro.', 'Medio ambiente', 'Plaza de Armas de Huánuco', '2026-12-01 00:00:00', 15, 'abierta', '2026-12-01 17:37:13', '2026-12-01 17:37:13', 10);

INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas, codigo_constancia) VALUES (1, 1, 3, 'Vivo cerca del río y quiero ayudar a mantenerlo limpio.', 'Fines de semana', 'aprobada', '2026-12-01 17:37:12', '2026-12-01 17:37:12', NULL, NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas, codigo_constancia) VALUES (2, 2, 8, 'Quiero participar y aportar con mi tiempo libre.', 'Tardes', 'pendiente', '2026-12-01 17:37:12', '2026-12-01 17:37:12', NULL, NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas, codigo_constancia) VALUES (3, 4, 8, 'Quiero participar y aportar con mi tiempo libre.', 'Tardes', 'pendiente', '2026-12-01 17:37:12', '2026-12-01 17:37:12', NULL, NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas, codigo_constancia) VALUES (4, 2, 9, 'Quiero participar y aportar con mi tiempo libre.', 'Tardes', 'pendiente', '2026-12-01 17:37:13', '2026-12-01 17:37:13', NULL, NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas, codigo_constancia) VALUES (5, 4, 9, 'Quiero participar y aportar con mi tiempo libre.', 'Tardes', 'pendiente', '2026-12-01 17:37:13', '2026-12-01 17:37:13', NULL, NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas, codigo_constancia) VALUES (6, 8, 3, 'Quiero ayudar a las familias con frío.', 'Fines de semana', 'aprobada', '2026-12-01 17:37:13', '2026-12-01 17:37:13', 1, 6, 'ABRIGO2026');
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas, codigo_constancia) VALUES (7, 9, 8, 'Me interesa cuidar el ambiente.', 'Mañanas', 'aprobada', '2026-12-01 17:37:13', '2026-12-01 17:37:13', NULL, NULL, NULL);
INSERT INTO postulaciones (id, convocatoria_id, user_id, motivo, disponibilidad, estado, created_at, updated_at, asistio, horas, codigo_constancia) VALUES (8, 9, 9, 'Me interesa cuidar el ambiente.', 'Mañanas', 'aprobada', '2026-12-01 17:37:13', '2026-12-01 17:37:13', NULL, NULL, NULL);

INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (1, 'Primeros auxilios', 'Salud', '2026-12-01 17:37:13', '2026-12-01 17:37:13');
INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (2, 'Enseñanza', 'Educación', '2026-12-01 17:37:13', '2026-12-01 17:37:13');
INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (3, 'Reforestación', 'Medio ambiente', '2026-12-01 17:37:13', '2026-12-01 17:37:13');
INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (4, 'Fotografía', 'Comunicación', '2026-12-01 17:37:13', '2026-12-01 17:37:13');
INSERT INTO habilidades (id, nombre, categoria, created_at, updated_at) VALUES (5, 'Cocina', 'Otros', '2026-12-01 17:37:13', '2026-12-01 17:37:13');

INSERT INTO notificaciones (id, user_id, mensaje, leida, created_at, updated_at) VALUES (1, 3, 'Tu postulación a "Limpieza del río Huallaga" fue aprobada.', 0, '2026-12-01 17:37:13', '2026-12-01 17:37:13');
INSERT INTO notificaciones (id, user_id, mensaje, leida, created_at, updated_at) VALUES (2, 3, 'Ya puedes descargar tu constancia de "Campaña de abrigo (finalizada)".', 0, '2026-12-01 17:37:13', '2026-12-01 17:37:13');
