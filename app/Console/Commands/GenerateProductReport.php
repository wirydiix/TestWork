<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\GenerateProductReportJob;
use App\Services\Reports\ProductReportRowRepository;
use App\Services\Reports\ReportProcessLogger;
use Illuminate\Console\Command;

/**
 * Ставит в очередь задачу формирования CSV-отчета по товарам выбранной категории.
 */
class GenerateProductReport extends Command
{
    protected $signature = 'reports:products {category_id : Идентификатор категории товара}';

    protected $description = 'Добавляет задачу формирования CSV-отчета по товарам выбранной категории в очередь.';

    /**
     * Создать запись процесса и отправить формирование отчета в очередь.
     */
    public function handle(
        ProductReportRowRepository $rows,
        ReportProcessLogger $processLogger,
    ): int {
        $startedAt = microtime(true);
        $categoryId = (int) $this->argument('category_id');
        $process = $processLogger->createStarted();

        if (! $rows->categoryHasProducts($categoryId)) {
            $processLogger->markAsFailed($process, $startedAt);
            $this->error("Для категории {$categoryId} товары не найдены.");

            return self::FAILURE;
        }

        GenerateProductReportJob::dispatch($process->rp_id, $categoryId)
            ->onQueue('reports');

        $this->info("Задача формирования отчета поставлена в очередь. ID процесса: {$process->rp_id}");

        return self::SUCCESS;
    }
}
