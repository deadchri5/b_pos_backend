<?php

namespace App\Http\Dtos\Business;

use Spatie\LaravelData\Data;

/**
 * Fila genérica para la tabla de resumen de ingresos.
 * - index:        posición de la fila (0..n)
 * - key:          valor del bucket (hora 8-23, día ISO 1-7, semana del mes 1-5)
 * - label:        texto listo para mostrar en la tabla
 * - transactions: número de ventas en el bucket
 * - total:        ingreso total del bucket
 * - average:      ticket promedio del bucket
 */
class IncomeSummaryDTO extends Data
{
    public function __construct(
        public int $index,
        public int $key,
        public string $label,
        public int $transactions,
        public float $total,
        public float $average,
    ) {}
}
