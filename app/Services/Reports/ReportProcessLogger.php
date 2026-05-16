<?php

declare(strict_types=1);

namespace App\Services\Reports;

use App\Models\ProcessStatus;
use App\Models\ReportProcess;

/**
 * Обновляет журнал выполнения процессов формирования отчетов.
 */
final class ReportProcessLogger
{
    /**
     * Создать запись процесса в статусе запуска.
     */
    public function createStarted(): ReportProcess
    {
        return ReportProcess::query()->create([
            'rp_pid' => getmypid() ?: 0,
            'rp_start_datetime' => now(),
            'ps_id' => ProcessStatus::STARTED,
        ]);
    }

    /**
     * Отметить процесс как выполняемый текущим worker-процессом.
     */
    public function markAsRunning(int $reportProcessId): ReportProcess
    {
        $process = ReportProcess::query()->findOrFail($reportProcessId);
        $process->update([
            'rp_pid' => getmypid() ?: 0,
            'ps_id' => ProcessStatus::STARTED,
        ]);

        return $process;
    }

    /**
     * Отметить процесс как успешно завершенный.
     */
    public function markAsCompleted(ReportProcess $process, float $startedAt, string $filePath): void
    {
        $process->update([
            'rp_exec_time' => $this->calculateExecutionTime($startedAt),
            'ps_id' => ProcessStatus::COMPLETED,
            'rp_file_save_path' => $filePath,
        ]);
    }

    /**
     * Отметить процесс как завершенный с ошибкой.
     */
    public function markAsFailed(ReportProcess $process, ?float $startedAt = null): void
    {
        $attributes = [
            'ps_id' => ProcessStatus::FAILED,
        ];

        if ($startedAt !== null) {
            $attributes['rp_exec_time'] = $this->calculateExecutionTime($startedAt);
        }

        $process->update($attributes);
    }

    /**
     * Отметить процесс как ошибочный, если он еще не завершен успешно.
     */
    public function markAsFailedById(int $reportProcessId): void
    {
        $process = ReportProcess::query()->find($reportProcessId);

        if (! $process instanceof ReportProcess || $process->ps_id === ProcessStatus::COMPLETED) {
            return;
        }

        $this->markAsFailed($process);
    }

    /**
     * Посчитать время выполнения процесса в секундах.
     */
    private function calculateExecutionTime(float $startedAt): float
    {
        return round(microtime(true) - $startedAt, 3);
    }
}
