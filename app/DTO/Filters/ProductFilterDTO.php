<?php

namespace App\DTO\Filters;

readonly class ProductFilterDTO
{
    public function __construct(
        public ?int $id = null,
        public array $ids = [],
        public ?int $perPage = null,
        public ?int $categoryId = null,
        public ?int $take = 8,
        public ?string $slug= null,
        public ?string $search= null,
        public bool $orderByOrder = false,
        public bool $isRandom = false,
        public bool $isLatest = true,
        public bool $isSaleOff = false,
        public bool $formatCheckQuantity = false,
        public bool $formatCalculatePrice = true,
        public bool $withCategory = true,
    ) {
    }
}
