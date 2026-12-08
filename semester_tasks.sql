-- Filter tugas per semester (OPSIONAL).
-- Jalankan sekali di phpMyAdmin (tab SQL) pada database TaskMate.
-- Aman walau file PHP/JS baru belum di-upload: kode lama tidak membaca kolom ini.
-- 1) Tambah kolom semester di tabel tasks (boleh kosong).
ALTER TABLE tasks ADD COLUMN semester TINYINT UNSIGNED NULL DEFAULT NULL AFTER category;
-- 2) Tugas yang sudah ada dimasukkan ke semester user saat ini, jadi tidak ada yang hilang.
UPDATE tasks t JOIN users u ON u.id = t.user_id SET t.semester = u.semester WHERE t.semester IS NULL;
-- 3) Index supaya filter per semester tetap cepat.
ALTER TABLE tasks ADD INDEX idx_tasks_user_semester (user_id, semester);
