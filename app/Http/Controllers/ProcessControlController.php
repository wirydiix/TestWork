<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ProcessStatus;
use App\Models\ReportProcess;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Отображает журнал процессов формирования отчетов и отдает файлы на скачивание.
 */
class ProcessControlController extends Controller
{
    /**
     * Показать постраничную таблицу процессов формирования отчетов.
     */
    public function index(): View
    {
        $processes = ReportProcess::query()
            ->with('status')
            ->orderByDesc('rp_id')
            ->paginate(50);

        return view('processes.index', [
            'processes' => $processes,
        ]);
    }

    /**
     * Скачать файл сформированного отчета для успешного процесса.
     */
    public function download(ReportProcess $process): BinaryFileResponse
    {
        abort_unless(
            $process->ps_id === ProcessStatus::COMPLETED && filled($process->rp_file_save_path),
            404
        );

        $reportsRoot = realpath(storage_path('app/private/reports'));
        $filePath = realpath(storage_path('app/private/'.$process->rp_file_save_path));

        abort_if($reportsRoot === false || $filePath === false, 404);
        abort_unless(str_starts_with($filePath, $reportsRoot), 404);

        return response()->download($filePath, basename($process->rp_file_save_path));
    }
}
