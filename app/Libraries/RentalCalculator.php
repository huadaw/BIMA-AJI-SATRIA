<?php

namespace App\Libraries;

class RentalCalculator
{
    /**
     * Hitung denda keterlambatan
     * 
     * @param string $tglKembaliRencana (Y-m-d)
     * @param string $tglKembaliReal (Y-m-d)
     * @param int $dendaPerHari
     * @return int Total denda
     */
    public function hitungDenda(string $tglKembaliRencana, string $tglKembaliReal, int $dendaPerHari = 50000): int
    {
        $rencana = strtotime($tglKembaliRencana);
        $real = strtotime($tglKembaliReal);

        if ($real <= $rencana) {
            return 0;
        }

        $selisihDetik = $real - $rencana;
        $selisihHari = ceil($selisihDetik / (60 * 60 * 24));

        return $selisihHari * $dendaPerHari;
    }
}
