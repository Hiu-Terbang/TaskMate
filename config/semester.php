<?php
// Filter tugas per semester.
// Fitur ini baru aktif kalau tabel tasks sudah punya kolom "semester" (jalankan semester_tasks.sql).
// Kalau kolomnya belum ada, semua query jalan seperti versi lama: tugas tidak difilter.
function semester_ready(PDO $pdo): bool {
    static $ready = null;
    if ($ready === null) {
        $ready = (bool)$pdo->query("SHOW COLUMNS FROM tasks LIKE 'semester'")->fetch();
    }
    return $ready;
}
// Semester aktif = semester yang dipilih user di Dashboard (kolom users.semester).
function active_semester(PDO $pdo, int $uid): int {
    $q = $pdo->prepare('SELECT semester FROM users WHERE id = ?');
    $q->execute([$uid]);
    return (int)$q->fetchColumn() ?: 1;
}
// Potongan WHERE + parameternya. Tugas lama yang semesternya kosong (NULL) tetap ikut tampil.
function semester_where(PDO $pdo, int $uid): array {
    if (!semester_ready($pdo)) return ['', []];
    return [' AND (semester = ? OR semester IS NULL)', [active_semester($pdo, $uid)]];
}
