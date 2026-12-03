<?php

declare(strict_types=1);

require __DIR__ . '/../app/students.php';

function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function withFilters(string $path, array $filters, array $extra = []): string
{
    $query = http_build_query(array_filter($filters + $extra, static fn ($value) => $value !== ''));
    return $query === '' ? $path : $path . '?' . $query;
}

date_default_timezone_set('Asia/Jakarta');
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

$path = rtrim(explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0], '/') ?: '/';
if (PHP_SAPI === 'cli-server' && str_starts_with($path, '/assets/')) {
    return false;
}
if ($path === '/blog') {
    require __DIR__ . '/../views/blog.php';
    return;
}
if (!in_array($path, ['/', '/laporan.pdf'], true)) {
    http_response_code(404);
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Halaman tidak ditemukan</title><h1>Halaman tidak ditemukan</h1><a href="/">Kembali ke RuangLapor</a>';
    return;
}

try {
    $db = studentDatabase();
    $programs = $db->query('SELECT DISTINCT prodi FROM mahasiswa ORDER BY prodi')->fetchAll(PDO::FETCH_COLUMN);
    $cohorts = array_map('strval', $db->query('SELECT DISTINCT angkatan FROM mahasiswa ORDER BY angkatan DESC')->fetchAll(PDO::FETCH_COLUMN));
    $filters = studentFilters($_GET, $programs, $cohorts);
    $students = findStudents($db, $filters);
} catch (PDOException $exception) {
    error_log('RuangLapor: database tidak tersedia (' . $exception->getCode() . ')');
    http_response_code(503);
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Data tidak tersedia</title><h1>Data mahasiswa belum bisa dimuat</h1><p>Silakan coba lagi nanti.</p><a href="/">Muat ulang</a>';
    return;
}

$isDemo = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
$source = $isDemo ? 'Data simulasi' : 'Data akademik';
$total = count($students);

if ($path === '/laporan.pdf') {
    require __DIR__ . '/../vendor/autoload.php';
    require __DIR__ . '/../app/StudentReport.php';

    $pdf = new StudentReport($filters, $total, $source);
    $pdf->writeStudents($students);
    $filename = 'laporan-mahasiswa' . ($filters['angkatan'] !== '' ? '-' . $filters['angkatan'] : '') . '.pdf';
    $pdf->Output(($_GET['unduh'] ?? '') === '1' ? 'D' : 'I', $filename);
    return;
}

$perPage = 7;
$pages = max(1, (int) ceil($total / $perPage));
$requestedPage = filter_var($_GET['halaman'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$page = min($pages, $requestedPage ?: 1);
$offset = ($page - 1) * $perPage;
$pageStudents = array_slice($students, $offset, $perPage);
$pdfLink = withFilters('/laporan.pdf', $filters);
$downloadLink = withFilters('/laporan.pdf', $filters, ['unduh' => 1]);
$hasFilters = (bool) array_filter($filters, static fn ($value) => $value !== '');
require __DIR__ . '/../views/dashboard.php';
