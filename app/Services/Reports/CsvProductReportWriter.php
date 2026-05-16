<?php

declare(strict_types=1);

namespace App\Services\Reports;

use App\Data\Reports\ProductReportRow;
use RuntimeException;

/**
 * Записывает отчет по товарам в CSV-файл.
 */
final class CsvProductReportWriter
{
    private const REPORT_DIRECTORY = 'reports';

    /**
     * Записать CSV-файл и вернуть относительный путь для сохранения в журнале.
     *
     * @param  iterable<ProductReportRow>  $rows
     */
    public function write(string $fileName, iterable $rows): string
    {
        $directory = $this->ensureReportDirectoryExists();
        $filePath = $directory.DIRECTORY_SEPARATOR.$fileName;
        $handle = fopen($filePath, 'wb');

        if ($handle === false) {
            throw new RuntimeException('Не удалось открыть файл отчета для записи.');
        }

        try {
            $this->writeHeader($handle);

            foreach ($rows as $row) {
                $this->writeRow($handle, $row);
            }
        } finally {
            fclose($handle);
        }

        return self::REPORT_DIRECTORY.'/'.$fileName;
    }

    /**
     * Создать директорию отчетов, если она еще не существует.
     */
    private function ensureReportDirectoryExists(): string
    {
        $directory = storage_path('app/private/'.self::REPORT_DIRECTORY);

        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Не удалось создать директорию для отчетов.');
        }

        return $directory;
    }

    /**
     * Записать заголовок CSV-файла.
     *
     * @param  resource  $handle
     */
    private function writeHeader(mixed $handle): void
    {
        fputcsv($handle, ['manufacturer_name', 'product_name', 'price', 'price_date']);
    }

    /**
     * Записать строку CSV-файла.
     *
     * @param  resource  $handle
     */
    private function writeRow(mixed $handle, ProductReportRow $row): void
    {
        fputcsv($handle, [
            $row->manufacturerName,
            $row->productName,
            number_format($row->price, 2, '.', ''),
            $row->priceDate->toDateString(),
        ]);
    }
}
