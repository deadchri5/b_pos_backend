<?php

namespace App\Http\Dtos\Business;

use Spatie\LaravelData\Data;

class MostSelledProductDTO extends Data
{
    public function __construct (
        public int $id,
        public string $name,
        public string $category,
        public float $unitssold,
        public float $revenue,
    ) {}
}
