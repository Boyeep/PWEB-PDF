<?php $section = 'blog'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Cara membuat laporan mahasiswa dari MySQL dengan PHP dan FPDF.">
    <title>Membuat Laporan PDF dengan PHP dan FPDF | RuangLapor</title>
    <link rel="stylesheet" href="/assets/site.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
<main class="shell blog-page" id="konten">
    <div class="panel article-shell">
        <?php readfile(__DIR__ . '/article.html'); ?>
    </div>
</main>
<footer class="shell site-footer"><p>RuangLapor</p><a href="/">Kembali ke dasbor</a></footer>
</body>
</html>
