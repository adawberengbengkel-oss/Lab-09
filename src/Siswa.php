<?php

declare(strict_types=1);

require_once __DIR__ . '/NilaiTidakValidException.php';

class Siswa
{
    private string $nama;
    private int $nilai = 0;

    public function __construct(string $nama = 'Rabiatul Adawiyah')
    {
        $this->nama = $nama;
    }

    /**
     * @throws NilaiTidakValidException
     */
    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException("Nilai {$nilai} tidak valid. Harus berada pada rentang 0-100.");
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}
