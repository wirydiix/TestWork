<?php

declare(strict_types=1);

namespace App\Services\Reports;

use Carbon\CarbonInterface;

/**
 * Формирует имя файла отчета по формату технического задания.
 */
final class ProductReportFileNameFactory
{
    /**
     * Создать имя CSV-файла отчета.
     */
    public function make(int $manufacturerId, int $categoryId, CarbonInterface $startedAt): string
    {
        return sprintf(
            'report_%d_%d_%s.csv',
            $manufacturerId,
            $categoryId,
            $startedAt->format('Y-m-d_H-i-s'),
        );
    }
}
