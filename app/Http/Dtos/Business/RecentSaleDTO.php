<?php

namespace App\Http\Dtos\Business;

use Spatie\LaravelData\Data;

class RecentSaleDTO extends Data
{
    public function __construct (
        public string $folio,
        public string $fecha,
        public int $articulos,
        public ?string $pago,
        public float $total,
    ) {}
}
