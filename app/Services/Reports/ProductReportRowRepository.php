<?php

declare(strict_types=1);

namespace App\Services\Reports;

use App\Data\Reports\ProductReportRow;
use Generator;
use Illuminate\Database\DatabaseManager;

/**
 * Получает данные для отчета по товарам из PostgreSQL.
 */
final class ProductReportRowRepository
{
    /**
     * Создать репозиторий строк отчета.
     */
    public function __construct(
        private readonly DatabaseManager $database,
    ) {}

    /**
     * Проверить, есть ли товары в указанной категории.
     */
    public function categoryHasProducts(int $categoryId): bool
    {
        return $this->database
            ->connection()
            ->table('product')
            ->where('category_id', $categoryId)
            ->exists();
    }

    /**
     * Найти первого производителя в категории для имени файла.
     */
    public function findFirstManufacturerId(int $categoryId): ?int
    {
        $manufacturerId = $this->database
            ->connection()
            ->table('product')
            ->where('category_id', $categoryId)
            ->orderBy('manufacturer_id')
            ->value('manufacturer_id');

        return $manufacturerId === null ? null : (int) $manufacturerId;
    }

    /**
     * Получить строки отчета потоково без загрузки всего результата в память.
     *
     * @return Generator<int, ProductReportRow>
     */
    public function cursorMinMaxRows(int $categoryId): Generator
    {
        foreach ($this->database->connection()->cursor($this->minMaxPriceSql(), [
            'category_id' => $categoryId,
        ]) as $row) {
            yield ProductReportRow::fromDatabaseRow($row);
        }
    }

    /**
     * Вернуть SQL для выборки минимальной и максимальной цены товара за последние 7 дней.
     */
    private function minMaxPriceSql(): string
    {
        return <<<'SQL'
            WITH ranked_prices AS (
                SELECT
                    p.product_id,
                    m.manufacturer_name,
                    p.product_name,
                    pr.price,
                    pr.price_date,
                    ROW_NUMBER() OVER (
                        PARTITION BY p.product_id
                        ORDER BY pr.price ASC, pr.price_date ASC, pr.price_id ASC
                    ) AS min_rank,
                    ROW_NUMBER() OVER (
                        PARTITION BY p.product_id
                        ORDER BY pr.price DESC, pr.price_date DESC, pr.price_id DESC
                    ) AS max_rank
                FROM product AS p
                INNER JOIN manufacturer AS m ON m.manufacturer_id = p.manufacturer_id
                INNER JOIN price AS pr ON pr.product_id = p.product_id
                WHERE p.category_id = :category_id
                    AND pr.price_date BETWEEN CURRENT_DATE - INTERVAL '7 days' AND CURRENT_DATE
            )
            SELECT manufacturer_name, product_name, price, price_date, product_id, 1 AS row_order
            FROM ranked_prices
            WHERE min_rank = 1

            UNION ALL

            SELECT manufacturer_name, product_name, price, price_date, product_id, 2 AS row_order
            FROM ranked_prices
            WHERE max_rank = 1

            ORDER BY product_id, row_order
            SQL;
    }
}
