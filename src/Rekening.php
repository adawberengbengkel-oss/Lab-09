<?php

declare(strict_types=1);

require_once __DIR__ . '/SaldoTidakCukupException.php';

class Rekening
{
    private float $saldo;

    public function __construct(float $saldo = 0.0)
    {
        $this->saldo = $saldo;
    }

    /**
     * @throws SaldoTidakCukupException
     */
    public function tarik(float $jumlah): float
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            throw new SaldoTidakCukupException("Saldo tidak cukup untuk menarik sebesar {$jumlah}. Saldo saat ini: {$this->saldo}.");
        }

        $this->saldo -= $jumlah;

        return $this->saldo;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}
