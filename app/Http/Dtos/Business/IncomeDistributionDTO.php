<?php

namespace App\Http\Dtos\Business;

use Spatie\LaravelData\Data;

class IncomeDistributionDTO extends Data
{
    public function __construct (
        public string $method,
        public int $quantity,
        public float $total,
    ) {}
}
