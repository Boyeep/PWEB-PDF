<?php $section = 'dashboard'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Saring daftar mahasiswa, periksa pratinjau, dan ekspor laporan PDF.">
    <title>Laporan Mahasiswa | RuangLapor</title>
    <link rel="stylesheet" href="/assets/site.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
<main class="shell dashboard" id="konten">
    <section class="intro" aria-labelledby="judul">
        <div>
            <p class="eyebrow"><span aria-hidden="true"></span> Pelaporan akademik</p>
            <h1 id="judul">Laporan Mahasiswa</h1>
            <p>Saring daftar mahasiswa dan ekspor hasilnya ke dokumen PDF.</p>
        </div>
        <dl class="intro-stats" aria-label="Ringkasan hasil filter">
            <div><dt>Mahasiswa</dt><dd><?= e($total) ?></dd></div>
            <div><dt>Program studi</dt><dd><?= e(count(array_unique(array_column($students, 'prodi')))) ?></dd></div>
            <div><dt>Angkatan</dt><dd><?= e(count(array_unique(array_column($students, 'angkatan')))) ?></dd></div>
        </dl>
    </section>

    <div class="workspace">
        <section class="panel roster" aria-labelledby="daftar">
            <div class="panel-head">
                <div><h2 id="daftar">Daftar mahasiswa</h2><p><?= e($source) ?></p></div>
                <span class="count"><?= e($total) ?> hasil</span>
            </div>
            <form class="filters" method="get" action="/">
                <div class="field search">
                    <label for="q">Cari mahasiswa</label>
                    <input id="q" name="q" type="search" maxlength="100" value="<?= e($filters['q']) ?>" placeholder="Nama atau NIM">
                </div>
                <div class="field">
                    <label for="prodi">Program studi</label>
                    <select id="prodi" name="prodi">
                        <option value="">Semua prodi</option>
                        <?php foreach ($programs as $program): ?>
                            <option value="<?= e($program) ?>"<?= $filters['prodi'] === $program ? ' selected' : '' ?>><?= e($program) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="angkatan">Angkatan</label>
                    <select id="angkatan" name="angkatan">
                        <option value="">Semua</option>
                        <?php foreach ($cohorts as $cohort): ?>
                            <option value="<?= e($cohort) ?>"<?= $filters['angkatan'] === $cohort ? ' selected' : '' ?>><?= e($cohort) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="button filter-button" type="submit">Terapkan</button>
                <?php if ($hasFilters): ?><a class="reset" href="/">Hapus filter</a><?php endif; ?>
            </form>

            <?php if ($pageStudents): ?>
                <div class="table-wrap">
                    <table class="student-table">
                        <caption class="sr-only">Daftar mahasiswa sesuai filter</caption>
                        <thead><tr><th scope="col">NIM</th><th scope="col">Nama mahasiswa</th><th scope="col">Program studi</th><th scope="col">Angkatan</th></tr></thead>
                        <tbody>
                        <?php foreach ($pageStudents as $student): ?>
                            <tr>
                                <td class="student-nim"><?= e($student['nim']) ?></td>
                                <th scope="row"><?= e($student['nama']) ?></th>
                                <td><?= e($student['prodi']) ?></td>
                                <td><?= e($student['angkatan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="table-foot">
                    <span>Menampilkan <?= e($offset + 1) ?> sampai <?= e($offset + count($pageStudents)) ?> dari <?= e($total) ?></span>
                    <?php if ($pages > 1): ?>
                        <nav class="pagination" aria-label="Halaman daftar mahasiswa">
                            <?php if ($page > 1): ?>
                                <a href="<?= e(withFilters('/', $filters, ['halaman' => $page - 1])) ?>" aria-label="Halaman sebelumnya"><span class="chevron previous" aria-hidden="true"></span></a>
                            <?php endif; ?>
                            <span>Halaman <?= e($page) ?> dari <?= e($pages) ?></span>
                            <?php if ($page < $pages): ?>
                                <a href="<?= e(withFilters('/', $filters, ['halaman' => $page + 1])) ?>" aria-label="Halaman berikutnya"><span class="chevron" aria-hidden="true"></span></a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="empty-state"><strong>Mahasiswa tidak ditemukan</strong><p>Coba nama, NIM, atau pilihan filter lain.</p></div>
            <?php endif; ?>
        </section>

        <section class="panel export" aria-labelledby="pratinjau">
            <div class="panel-head">
                <div><h2 id="pratinjau">Pratinjau laporan</h2><p>Cuplikan halaman pertama</p></div>
                <span class="file-label">PDF<span aria-hidden="true"> / </span>A4</span>
            </div>
            <div class="preview-stage" aria-hidden="true">
                <div class="paper">
                    <p class="paper-brand">RUANGLAPOR / AKADEMIK</p>
                    <p class="paper-title">Daftar Mahasiswa</p>
                    <p><?= e($total) ?> mahasiswa | <?= e($source) ?></p>
                    <p>Program studi: <?= e($filters['prodi'] ?: 'Semua') ?> | Angkatan: <?= e($filters['angkatan'] ?: 'Semua') ?></p>
                    <?php if ($filters['q'] !== ''): ?><p>Pencarian: <?= e($filters['q']) ?></p><?php endif; ?>
                    <table>
                        <thead><tr><th>No.</th><th>NIM</th><th>Nama mahasiswa</th><th>Program studi</th><th>Angkatan</th></tr></thead>
                        <tbody>
                        <?php foreach (array_slice($students, 0, 8) as $index => $student): ?>
                            <tr><td><?= e($index + 1) ?></td><td><?= e($student['nim']) ?></td><td><?= e($student['nama']) ?></td><td><?= e($student['prodi']) ?></td><td><?= e($student['angkatan']) ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (!$students): ?><tr><td colspan="5">Tidak ada mahasiswa yang cocok dengan filter.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="export-actions">
                <a class="button secondary" href="<?= e($pdfLink) ?>">Buka PDF</a>
                <a class="button primary" href="<?= e($downloadLink) ?>"><span class="download-mark" aria-hidden="true"></span> Unduh PDF</a>
                <p>PDF mencakup seluruh hasil filter.</p>
            </div>
        </section>
    </div>
</main>
<footer class="shell site-footer"><p>RuangLapor</p><a href="/blog">Cara laporan dibuat</a></footer>
</body>
</html>
