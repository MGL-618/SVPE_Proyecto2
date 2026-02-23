<?php
class Generador {
    public function calcular($semilla, $a, $c, $m, $cantidad) {
        $resultados = [];
        $x_actual = $semilla;
        $frecuencias = array_fill(0, 5, 0); // 5 intervalos para uniformidad

        for ($i = 0; $i < $cantidad; $i++) {
            $x_siguiente = ($a * $x_actual + $c) % $m;
            $ri = $x_siguiente / ($m - 1);
            
            // Clasificar en intervalos (0.0-0.2, 0.2-0.4, etc.)
            $intervalo = min(floor($ri / 0.2), 4);
            $frecuencias[$intervalo]++;

            $resultados['series'][] = [
                'n' => $i + 1,
                'x' => $x_siguiente,
                'ri' => round($ri, 4)
            ];
            $x_actual = $x_siguiente;
        }

        // Prueba Ji-Cuadrada
        $esperada = $cantidad / 5;
        $suma_ji = 0;
        foreach ($frecuencias as $observada) {
            $suma_ji += pow($observada - $esperada, 2) / $esperada;
        }

        $resultados['frecuencias'] = $frecuencias;
        $resultados['estadistico'] = round($suma_ji, 4);
        // Valor crítico para 4 grados de libertad al 95% de confianza es 9.48
        $resultados['confiable'] = ($suma_ji < 9.48); 
        
        return $resultados;
    }
}