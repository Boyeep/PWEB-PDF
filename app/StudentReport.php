<?php

declare(strict_types=1);

final class StudentReport extends FPDF
{
    private const WIDTHS = [12, 30, 66, 56, 22];
    private const LABELS = ['No.', 'NIM', 'Nama mahasiswa', 'Program studi', 'Angkatan'];

    public function __construct(private array $filters, private int $total, private string $source)
    {
        parent::__construct('P', 'mm', 'A4');
        $this->SetMargins(12, 12, 12);
        $this->SetAutoPageBreak(false);
        $this->AliasNbPages();
        $this->SetTitle('Daftar Mahasiswa');
        $this->SetAuthor('RuangLapor');
    }

    public function Header(): void
    {
        $this->SetFillColor(48, 66, 175);
        $this->Rect(12, 12, 186, 1.1, 'F');
        $this->SetY(17);
        $this->SetTextColor(48, 66, 175);
        $this->SetFont('Helvetica', 'B', 9);
        $this->Cell(0, 6, 'RUANGLAPOR / AKADEMIK', 0, 1);
        $this->SetTextColor(26, 33, 56);
        $this->SetFont('Helvetica', 'B', 24);
        $this->Cell(0, 12, 'Daftar Mahasiswa', 0, 1);
        $this->SetFont('Helvetica', '', 9);
        $this->Cell(0, 6, $this->total . ' mahasiswa | ' . $this->source, 0, 1);
        $this->MultiCell(0, 5, self::encode(
            'Program studi: ' . ($this->filters['prodi'] ?: 'Semua')
            . ' | Angkatan: ' . ($this->filters['angkatan'] ?: 'Semua')
            . ($this->filters['q'] !== '' ? ' | Pencarian: ' . $this->filters['q'] : '')
        ));
        $this->Ln(4);

        $this->SetFillColor(234, 238, 255);
        $this->SetTextColor(38, 53, 135);
        $this->SetFont('Helvetica', 'B', 9);
        foreach (self::LABELS as $index => $label) {
            $align = $index === 0 || $index === 4 ? 'C' : 'L';
            $this->Cell(self::WIDTHS[$index], 8, $label, 0, 0, $align, true);
        }
        $this->Ln();
    }

    public function Footer(): void
    {
        $this->SetY(-16);
        $this->SetDrawColor(218, 223, 238);
        $this->Line(12, $this->GetY(), 198, $this->GetY());
        $this->SetTextColor(77, 88, 115);
        $this->SetFont('Helvetica', '', 8);
        $this->Cell(120, 7, 'RuangLapor | Laporan akademik');
        $this->Cell(66, 7, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'R');
    }

    public function writeStudents(array $students): void
    {
        $this->AddPage();
        $this->SetFont('Helvetica', '', 9);
        $this->SetTextColor(26, 33, 56);

        if (!$students) {
            $this->Cell(0, 10, 'Tidak ada mahasiswa yang cocok dengan filter.', 0, 1, 'C');
            return;
        }

        foreach ($students as $index => $student) {
            $values = [(string) ($index + 1), $student['nim'], $student['nama'], $student['prodi'], (string) $student['angkatan']];
            $columns = [];
            foreach ($values as $column => $value) {
                $columns[] = $this->wrap(self::encode($value), self::WIDTHS[$column] - 3);
            }
            $height = max(array_map('count', $columns)) * 5 + 2;
            if ($this->GetY() + $height > 274) {
                $this->AddPage();
            }

            $top = $this->GetY();
            if ($index % 2 === 1) {
                $this->SetFillColor(247, 248, 253);
                $this->Rect(12, $top, 186, $height, 'F');
            }
            $this->SetDrawColor(231, 235, 246);
            $this->Line(12, $top + $height, 198, $top + $height);
            $this->SetTextColor(26, 33, 56);
            $left = 12;
            foreach ($columns as $column => $lines) {
                $align = $column === 0 || $column === 4 ? 'C' : 'L';
                foreach ($lines as $row => $line) {
                    $this->SetXY($left, $top + 1 + $row * 5);
                    $this->Cell(self::WIDTHS[$column], 5, $line, 0, 0, $align);
                }
                $left += self::WIDTHS[$column];
            }
            $this->SetY($top + $height);
        }
    }

    private static function encode(string $text): string
    {
        $text = preg_replace('/[\p{Cc}\s]+/u', ' ', $text) ?? '';
        return iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', trim($text)) ?: ($text === '0' ? '0' : '');
    }

    private function wrap(string $text, float $width): array
    {
        $lines = [];
        while ($this->GetStringWidth($text) > $width) {
            $length = 1;
            while ($this->GetStringWidth(substr($text, 0, $length + 1)) <= $width) {
                $length++;
            }
            $space = strrpos(substr($text, 0, $length + 1), ' ');
            if ($space !== false && $space > 0) {
                $length = $space;
            }
            $lines[] = substr($text, 0, $length);
            $text = ltrim(substr($text, $length));
        }
        $lines[] = $text;

        return $lines;
    }
}
