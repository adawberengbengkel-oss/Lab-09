<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Siswa.php';
require_once __DIR__ . '/src/Rekening.php';
require_once __DIR__ . '/src/NilaiTidakValidException.php';
require_once __DIR__ . '/src/SaldoTidakCukupException.php';

// Identitas: Rabiatul Adawiyah (24.24.032999) - PTI UMPR

try {
    $siswa = new Siswa('Rabiatul Adawiyah');
    $siswa->setNilai(150);
} catch (NilaiTidakValidException $e) {
    echo 'Tertangkap: ' . $e->getMessage() . PHP_EOL;
}

try {
    $rekening = new Rekening(100000);
    $sisa = $rekening->tarik(40000);
    echo "Saldo tersisa setelah tarik 40.000: {$sisa}" . PHP_EOL;
    $rekening->tarik(200000);
} catch (SaldoTidakCukupException $e) {
    echo 'Tertangkap: ' . $e->getMessage() . PHP_EOL;
}
