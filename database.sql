DROP TABLE "migrations";
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

DROP TABLE "sqlite_sequence";
CREATE TABLE sqlite_sequence(name,seq);

DROP TABLE "users";
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "nama" varchar not null, "email" varchar not null, "password" varchar not null, "flag" tinyint(1) not null, "created_at" datetime, "updated_at" datetime);

DROP TABLE "password_reset_tokens";
CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

DROP TABLE "sessions";
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

DROP TABLE "cache";
CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

DROP TABLE "cache_locks";
CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

DROP TABLE "jobs";
CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

DROP TABLE "job_batches";
CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

DROP TABLE "failed_jobs";
CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" text not null, "queue" text not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

DROP TABLE "items";
CREATE TABLE "items" ("id" integer primary key autoincrement not null, "kode" varchar not null, "nama" varchar not null, "gambar" varchar, "harga" integer not null, "flag" tinyint(1) not null, "created_at" datetime, "updated_at" datetime);

DROP TABLE "roles";
CREATE TABLE "roles" ("id" integer primary key autoincrement not null, "nama" varchar not null, "flag" tinyint(1) not null, "created_at" datetime, "updated_at" datetime);

DROP TABLE "roles_users";
CREATE TABLE "roles_users" ("id" integer primary key autoincrement not null, "user_id" integer not null, "role_id" integer not null, "flag" tinyint(1) not null, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade, foreign key("role_id") references "roles"("id") on delete cascade);

DROP TABLE "personal_access_tokens";
CREATE TABLE "personal_access_tokens" ("id" integer primary key autoincrement not null, "tokenable_type" varchar not null, "tokenable_id" integer not null, "name" text not null, "token" varchar not null, "abilities" text, "last_used_at" datetime, "expires_at" datetime, "created_at" datetime, "updated_at" datetime);

DROP TABLE "penjualan_items";
CREATE TABLE "penjualan_items" ("id" integer primary key autoincrement not null, "penjualan_id" integer not null, "item_id" integer not null, "qty" double not null, "flag" tinyint(1) not null, "created_at" datetime, "updated_at" datetime, foreign key("penjualan_id") references "penjualan"("id"), foreign key("item_id") references "items"("id"));

DROP TABLE "pembayaran";
CREATE TABLE "pembayaran" ("id" integer primary key autoincrement not null, "kode" varchar not null, "penjualan_id" integer not null, "flag" tinyint(1) not null, "created_at" datetime, "updated_at" datetime, tgl_bayar DATE, "nominal" integer not null default '0', foreign key("penjualan_id") references "penjualan"("id"));

DROP TABLE "penjualan";
CREATE TABLE "penjualan" ("id" integer primary key autoincrement not null, "kode" varchar not null, "status" integer not null default '0', "flag" tinyint(1) not null, "created_at" datetime, "updated_at" datetime);

INSERT INTO "migrations" ("id", "migration", "batch") VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_28_173706_create_items_table', 1),
(5, '2025_11_29_050555_create_roles_table', 1),
(6, '2025_11_29_123549_create_roles_users_table', 1),
(7, '2025_11_29_140237_create_personal_access_tokens_table', 1),
(8, '2025_11_30_134758_create_penjualan_table', 1),
(9, '2025_11_30_135128_create_penjualan_items_table', 1),
(10, '2025_11_30_203817_create_pembayaran_table', 1),
(11, '2025_12_01_151145_remove_unique_from_kode_on_items_table', 2),
(12, '2025_12_01_151402_migration_temp', 2),
(13, '2025_12_01_191933_add_default_status_to_penjualan_table', 3),
(14, '2025_12_01_220811_change_structur_table_penjualan', 4),
(15, '2025_12_01_220811_change_structur_table_pembelian', 5),
(16, '2025_12_01_220811_change_structur_table_pembayaran', 6),
(17, '2025_12_02_004411_change_structure_table_penjualan_items', 7),
(18, '2025_12_02_005720_change_structure_table_penjualan', 8),
(19, '2025_12_02_005913_change_structure_table_penjualann', 9),
(20, '2025_12_02_104800_change_structure_table', 10);
INSERT INTO "sqlite_sequence" ("name", "seq") VALUES
('migrations', '20'),
('users', '2'),
('roles', '3'),
('roles_users', '1'),
('items', '11'),
('pembayaran', '6'),
('penjualan_items', '13'),
('penjualan', '6');
INSERT INTO "users" ("id", "nama", "email", "password", "flag", "created_at", "updated_at") VALUES
(2, 'User 1', 'user1@gmail.com', '$2y$12$kkXhfGcTvZvb1cd7zhGQDe2IzaJqNxMrH.hSWCU8WZ58WizKR.HQi', '1', '2025-11-30 21:50:06', '2025-11-30 21:50:06');

INSERT INTO "sessions" ("id", "user_id", "ip_address", "user_agent", "payload", "last_activity") VALUES
('xMEboYkFR7u6xvj3x1XyRzemUmv8gPO3vZAaYVND', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiVVFzQktYcFEzeEU2VjhGVmpwbTdTN1BFVXo1Ukc4RzM5cVNiSEw2SSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1764687503);





INSERT INTO "items" ("id", "kode", "nama", "gambar", "harga", "flag", "created_at", "updated_at") VALUES
(1, 'i0001', 'Pulpen', '1764582153-i0002_pulpen.png', 5000, '1', '2025-11-30 21:36:33', '2025-12-01 16:42:50'),
(2, 'i0002', 'Buku Tulis', '1764574910-_buku.png', 2000, '0', '2025-12-01 10:06:20', '2025-12-01 19:26:48'),
(3, 'i0003', 'Beras', NULL, 20000, '1', '2025-12-01 10:06:55', '2025-12-01 14:40:30'),
(4, 'i0004', 'Mouse', NULL, 50000, '0', '2025-12-01 11:06:09', '2025-12-02 20:07:30'),
(5, 'i0005', 'Mouse', '1764566603-i0005_Mouse Pink.png', 10000, '1', '2025-12-01 12:23:23', '2025-12-01 12:23:23'),
(6, 'i0006', 'Handphone', NULL, 2300000, '0', '2025-12-01 12:39:33', '2025-12-01 14:40:22'),
(7, 'i0007', 'Meja', '1764570336-_Meja.png', 1000000, '1', '2025-12-01 12:41:52', '2025-12-01 16:48:21'),
(8, 'i0008', 'Handphone', '1764576355-i0008_handphone.png', 10000000, '1', '2025-12-01 15:05:55', '2025-12-01 16:58:09'),
(9, 'i0009', 'Laptop', '1764582753-i0009_laptop.png', 30800000, '1', '2025-12-01 16:52:33', '2025-12-01 16:52:33'),
(10, 'i0010', 'Besi', '1764680841-i0010_besi.png', 8000, '1', '2025-12-01 16:57:33', '2025-12-02 20:07:21'),
(11, 'PJ0011', 'Kursi Kayu', '1764680792-PJ0011_Kursi Kayu.png', 25000000, '1', '2025-12-02 20:06:34', '2025-12-02 20:06:34');
INSERT INTO "roles" ("id", "nama", "flag", "created_at", "updated_at") VALUES
(1, 'Super Admin', '1', '2025-11-30 21:36:20', '2025-11-30 21:36:20'),
(2, 'Admin', '1', '2025-11-30 21:36:20', '2025-11-30 21:36:20'),
(3, 'Manager', '1', '2025-11-30 21:36:20', '2025-11-30 21:36:20');
INSERT INTO "roles_users" ("id", "user_id", "role_id", "flag", "created_at", "updated_at") VALUES
(1, 1, 1, '1', '2025-11-30 21:36:26', '2025-11-30 21:36:26');

INSERT INTO "penjualan_items" ("id", "penjualan_id", "item_id", "qty", "flag", "created_at", "updated_at") VALUES
(1, 1, 1, '2.0', '1', '2025-11-30 21:40:06', '2025-11-30 21:40:06'),
(2, 3, 5, '3.0', '0', '2025-12-02 15:52:52', '2025-12-02 20:10:26'),
(3, 3, 11, '3.0', '1', '2025-12-02 15:54:13', '2025-12-02 20:10:21'),
(4, 5, 3, '3.0', '1', '2025-12-02 16:24:26', '2025-12-02 16:33:03'),
(5, 5, 8, '2.0', '0', '2025-12-02 16:24:35', '2025-12-02 17:36:12'),
(6, 5, 3, '1.0', '0', '2025-12-02 17:03:57', '2025-12-02 17:11:37'),
(7, 5, 3, '1.0', '0', '2025-12-02 17:05:08', '2025-12-02 17:11:42'),
(8, 5, 8, '1.0', '1', '2025-12-02 17:05:26', '2025-12-02 17:05:26'),
(9, 5, 1, '3.0', '1', '2025-12-02 17:05:33', '2025-12-02 17:10:58'),
(10, 5, 10, '2.0', '1', '2025-12-02 17:12:07', '2025-12-02 18:16:46'),
(11, 6, 11, '3.0', '1', '2025-12-02 20:09:53', '2025-12-02 20:09:53'),
(12, 3, 5, '1.0', '1', '2025-12-02 20:10:33', '2025-12-02 20:10:33'),
(13, 6, 8, '2.0', '1', '2025-12-02 20:11:12', '2025-12-02 20:11:12');
INSERT INTO "pembayaran" ("id", "kode", "penjualan_id", "flag", "created_at", "updated_at", "tgl_bayar", "nominal") VALUES
(1, 'PB0001', 1, '1', '2025-11-30 21:37:37', '2025-11-30 21:37:37', '2025-11-30', 5000),
(2, 'PJ0002', 2, '1', '2025-12-01 23:58:18', '2025-12-02 00:35:15', NULL, 1000),
(3, 'PJ0003', 2, '1', '2025-12-02 00:00:20', '2025-12-02 00:34:26', '2025-11-30', 1000),
(4, 'PJ0004', 3, '1', '2025-12-02 00:35:48', '2025-12-02 00:35:48', '2025-12-04', 50000),
(5, 'PJ0005', 1, '1', '2025-12-02 21:37:42', '2025-12-02 21:38:16', '2025-12-24', 10000),
(6, 'PJ0006', 5, '1', '2025-12-02 21:41:49', '2025-12-02 21:58:17', '2025-11-18', 9000000);
INSERT INTO "penjualan" ("id", "kode", "status", "flag", "created_at", "updated_at") VALUES
(1, 'PJ0001', 1, '1', '2025-11-30 21:36:40', '2025-12-01 19:30:26'),
(2, 'PJ0002', 0, '0', '2025-12-01 19:22:30', '2025-12-02 20:10:06'),
(3, 'PJ0003', 0, '1', '2025-12-01 19:26:32', '2025-12-02 18:54:40'),
(4, 'PJ0004', 0, '1', '2025-12-01 21:38:10', '2025-12-01 21:41:41'),
(5, 'PJ0005', 0, '1', '2025-12-01 21:41:09', '2025-12-01 21:41:09'),
(6, 'PJ0006', 0, '1', '2025-12-02 20:09:38', '2025-12-02 20:09:38');
