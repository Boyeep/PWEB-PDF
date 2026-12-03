<?php

declare(strict_types=1);

function studentDatabase(): PDO
{
    $dsn = getenv('MYSQL_DSN');
    $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];

    if ($dsn !== false && $dsn !== '') {
        return new PDO($dsn, getenv('MYSQL_USER') ?: '', (string) getenv('MYSQL_PASSWORD'), $options + [
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    $db = new PDO('sqlite::memory:', null, null, $options);
    $db->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/../database/contoh.sql'));

    return $db;
}

function studentFilters(array $input, array $programs, array $cohorts): array
{
    $search = is_string($input['q'] ?? null) ? trim($input['q']) : '';
    if (preg_match('/^.{0,100}$/usD', $search) !== 1) {
        $search = '';
    }

    return [
        'q' => $search,
        'prodi' => in_array($input['prodi'] ?? '', $programs, true) ? $input['prodi'] : '',
        'angkatan' => in_array($input['angkatan'] ?? '', $cohorts, true) ? $input['angkatan'] : '',
    ];
}

function findStudents(PDO $db, array $filters): array
{
    $conditions = [];
    $values = [];

    if ($filters['q'] !== '') {
        $conditions[] = "(LOWER(nama) LIKE LOWER(:nama) ESCAPE '!' OR nim LIKE :nim ESCAPE '!')";
        $term = '%' . strtr($filters['q'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $values += ['nama' => $term, 'nim' => $term];
    }
    if ($filters['prodi'] !== '') {
        $conditions[] = 'prodi = :prodi';
        $values['prodi'] = $filters['prodi'];
    }
    if ($filters['angkatan'] !== '') {
        $conditions[] = 'angkatan = :angkatan';
        $values['angkatan'] = $filters['angkatan'];
    }

    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    $query = $db->prepare('SELECT nim, nama, prodi, angkatan FROM mahasiswa' . $where . ' ORDER BY nim');
    $query->execute($values);

    return $query->fetchAll();
}
