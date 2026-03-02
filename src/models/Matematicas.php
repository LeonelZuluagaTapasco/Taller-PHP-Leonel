<?php
namespace App\Models;

class Matematicas {
    // 1. Salario neto Colombia
    public function calcularSalarioNeto($bruto) {
        $salud = $bruto * 0.04;
        $pension = $bruto * 0.04;
        $auxilio = ($bruto <= 2600000) ? 162000 : 0;
        return ($bruto - $salud - $pension) + $auxilio;
    }

    // 2. Interés compuesto
    public function calcularInteres($capital, $tasa, $tiempo) {
        return $capital * pow((1 + ($tasa/100)), $tiempo);
    }
}