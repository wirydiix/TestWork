<?php

declare(strict_types=1);

namespace App\Data\Reports;

use Carbon\CarbonImmutable;

/**
 * Описывает одну строку CSV-отчета по цене товара.
 */
final readonly class ProductReportRow
{
    /**
     * Создать строку отчета.
     */
    public function __construct(
        public string $manufacturerName,
        public string $productName,
        public float $price,
        public CarbonImmutable $priceDate,
    ) {}

    /**
     * Создать строку отчета из результата SQL-запроса.
     */
    public static function fromDatabaseRow(object $row): self
    {
        return new self(
            manufacturerName: (string) $row->manufacturer_name,
            productName: (string) $row->product_name,
            price: (float) $row->price,
            priceDate: CarbonImmutable::parse((string) $row->price_date),
        );
    }
}
