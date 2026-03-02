<?php
namespace App\Controllers;

use App\Models\Matematicas;
use Carbon\Carbon;

class TallerController {
    public function mostrarTodo() {
        $mate = new Matematicas();
        $fecha = Carbon::now()->locale('es')->isoFormat('LLLL');

        // ESTUDIANTES 
        $estudiantes = [
            ["nombre" => "Leonel", "calificacion" => 4.5, "carrera" => "Ingeniería Informática"],
            ["nombre" => "Mauricio", "calificacion" => 3.8, "carrera" => "Ingeniería Informática"],
            ["nombre" => "Carlos", "calificacion" => 4.0, "carrera" => "Inteligencia Artificial"],
            ["nombre" => "Jennifer", "calificacion" => 3.5, "carrera" => "Ingeniería Mecatrónica"],
            ["nombre" => "Marta", "calificacion" => 4.8, "carrera" => "Medicina"],
            ["nombre" => "Laura", "calificacion" => 4.2, "carrera" => "Pedagogía"],
        ];

        // logica  promedios
        $sumas = []; $conteos = [];
        foreach ($estudiantes as $e) {
            $c = trim($e["carrera"]);
            if (!isset($sumas[$c])) { $sumas[$c] = 0; $conteos[$c] = 0; }
            $sumas[$c] += $e["calificacion"];
            $conteos[$c]++;
        }
        $promedios = [];
        foreach ($sumas as $carrera => $suma) {
            $promedios[$carrera] = $suma / $conteos[$carrera];
        }


        $promedioMasBajo = min($promedios);
        $carreraMasDificil = array_search($promedioMasBajo, $promedios);

        $estudiantesSobresalientes = [];
        foreach ($estudiantes as $est) {
            $c = trim($est["carrera"]);
            if ($est["calificacion"] > $promedios[$c]) {
                $estudiantesSobresalientes[] = [
                    "nombre" => $est["nombre"],
                    "nota" => $est["calificacion"],
                    "carrera" => $c
                ];
            }
        }

        // ENVIOS
        $envios = [
            ["id" => "E001", "ciudad" => "Manizales", "transportista" => "Leonel Zuluaga", "peso" => 15.5, "costo_kilo" => 2000, "estado" => "Entregado"],
            ["id" => "E002", "ciudad" => "Manizales", "transportista" => "Jennifer Gomez", "peso" => 25.0, "costo_kilo" => 1800, "estado" => "Entregado"],
            ["id" => "E003", "ciudad" => "Salento", "transportista" => "Juan Arturito", "peso" => 10.2, "costo_kilo" => 2200, "estado" => "En ruta"],
            ["id" => "E004", "ciudad" => "Bogotá", "transportista" => "Maelo Ruiz", "peso" => 30.0, "costo_kilo" => 1900, "estado" => "Entregado"],
            ["id" => "E005", "ciudad" => "Medellín", "transportista" => "Laura Lucia", "peso" => 12.0, "costo_kilo" => 2100, "estado" => "Cancelado"],
            ["id" => "E006", "ciudad" => "Pasto", "transportista" => "Pedrito Zulumbao", "peso" => 45.0, "costo_kilo" => 1700, "estado" => "Entregado"],
            ["id" => "E007", "ciudad" => "Medellín", "transportista" => "Mauricio Marin", "peso" => 8.5, "costo_kilo" => 2300, "estado" => "Entregado"],
        ];

        $entregasPorTransportista = [];

        foreach ($envios as $envio) {
            //  estado es "Entregado"
            if ($envio["estado"] === "Entregado") {
                $nombreT = $envio["transportista"];
                
                if (!isset($entregasPorTransportista[$nombreT])) {
                    $entregasPorTransportista[$nombreT] = 0;
                }
                $entregasPorTransportista[$nombreT]++;
            }
        }

        $maxEntregas = max($entregasPorTransportista);
        $mejorTransportista = array_search($maxEntregas, $entregasPorTransportista);

        $costoTotalEntregados = 0;
        $pesoPorCiudad = [];
        foreach ($envios as $envio) {
            if ($envio["estado"] === "Entregado") {
                $costoTotalEntregados += ($envio["peso"] * $envio["costo_kilo"]);
            }
            $ciudad = $envio["ciudad"];
            if (!isset($pesoPorCiudad[$ciudad])) { $pesoPorCiudad[$ciudad] = 0; }
            $pesoPorCiudad[$ciudad] += $envio["peso"];
        }
        $ciudadMasPesada = array_search(max($pesoPorCiudad), $pesoPorCiudad);

        $miSalario = $mate->calcularSalarioNeto(3500000);
        $miAhorro = $mate->calcularInteres(1000000, 10, 5);

        // Carga la vista y le pasa todas estas variables
        require_once __DIR__ . '/../../views/dashboard.php';
    }
    
}