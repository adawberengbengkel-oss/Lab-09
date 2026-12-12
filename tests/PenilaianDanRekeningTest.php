<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Siswa.php';
require_once __DIR__ . '/../src/Rekening.php';
require_once __DIR__ . '/../src/NilaiTidakValidException.php';
require_once __DIR__ . '/../src/SaldoTidakCukupException.php';

final class PenilaianDanRekeningTest extends TestCase
{
    // Skenario berhasil 1
    public function testSetNilaiValid(): void
    {
        $siswa = new Siswa('Rabiatul Adawiyah');
        $siswa->setNilai(88);
        $this->assertSame(88, $siswa->getNilai());
    }

    // Skenario berhasil 2
    public function testTarikSaldoValidMenyisakanSaldo(): void
    {
        $rekening = new Rekening(100000);
        $sisa = $rekening->tarik(40000);
        $this->assertSame(60000.0, $sisa);
        $this->assertSame(60000.0, $rekening->getSaldo());
    }

    // Skenario berhasil 3
    public function testTarikSeluruhSaldoBerhasil(): void
    {
        $rekening = new Rekening(50000);
        $sisa = $rekening->tarik(50000);
        $this->assertSame(0.0, $sisa);
    }

    // Skenario gagal 1 (melempar NilaiTidakValidException)
    public function testSetNilaiDiLuarBatasMelemparException(): void
    {
        $siswa = new Siswa('Rabiatul Adawiyah');
        $this->expectException(NilaiTidakValidException::class);
        $siswa->setNilai(150);
    }

    // Skenario gagal 2 (melempar SaldoTidakCukupException)
    public function testTarikMelebihiSaldoMelemparException(): void
    {
        $rekening = new Rekening(100000);
        $this->expectException(SaldoTidakCukupException::class);
        $rekening->tarik(250000);
    }
}
