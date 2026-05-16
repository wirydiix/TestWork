<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\Reports\CsvProductReportWriter;
use App\Services\Reports\ProductReportFileNameFactory;
use App\Services\Reports\ProductReportRowRepository;
use App\Services\Reports\ReportProcessLogger;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/**
 * Координирует формирование CSV-отчета по товарам выбранной категории.
 */
class GenerateProductReportJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 3600;

    /**
     * Создать задачу формирования отчета.
     */
    public function __construct(
        private readonly int $reportProcessId,
        private readonly int $categoryId,
    ) {}

    /**
     * Выполнить сценарий формирования CSV-отчета.
     */
    public function handle(
        ReportProcessLogger $processLogger,
        ProductReportRowRepository $rows,
        ProductReportFileNameFactory $fileNames,
        CsvProductReportWriter $writer,
    ): void {
        $startedAt = microtime(true);
        $process = $processLogger->markAsRunning($this->reportProcessId);

        try {
            $manufacturerId = $rows->findFirstManufacturerId($this->categoryId);

            if ($manufacturerId === null) {
                $processLogger->markAsFailed($process, $startedAt);

                return;
            }

            $fileName = $fileNames->make($manufacturerId, $this->categoryId, now());
            $filePath = $writer->write($fileName, $rows->cursorMinMaxRows($this->categoryId));

            $processLogger->markAsCompleted($process, $startedAt, $filePath);
        } catch (Throwable $exception) {
            $processLogger->markAsFailed($process, $startedAt);
            logger()->error('Не удалось сформировать отчет по товарам.', [
                'category_id' => $this->categoryId,
                'report_process_id' => $this->reportProcessId,
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }

    /**
     * Зафиксировать ошибку, если задача аварийно завершилась на уровне очереди.
     */
    public function failed(Throwable $exception): void
    {
        app(ReportProcessLogger::class)->markAsFailedById($this->reportProcessId);
    }
}
