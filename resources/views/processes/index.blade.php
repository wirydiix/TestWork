<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Контроль выполнения процессов</title>
    <style>
        body {
            color: #1f2937;
            font-family: Arial, sans-serif;
            margin: 32px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 10px 12px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
        }

        tr.failed {
            background: #fee2e2;
        }

        .empty {
            color: #6b7280;
            padding: 24px 0;
        }

        /*
         * Стили для pagination::default (ul.pagination), Laravel по умолчанию иначе
         * отдает pagination::tailwind, который без Tailwind ломает верстку.
         */
        .process-pagination {
            margin-top: 24px;
        }

        .process-pagination nav {
            display: block;
        }

        .process-pagination ul.pagination {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 0;
            align-items: center;
            margin: 0;
            padding: 0;
            list-style: none;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            overflow: hidden;
            background: #ffffff;
        }

        .process-pagination ul.pagination > li {
            margin: 0;
            padding: 0;
        }

        .process-pagination ul.pagination > li:not(:first-child) {
            border-left: 1px solid #d1d5db;
        }

        .process-pagination ul.pagination a,
        .process-pagination ul.pagination span {
            display: inline-block;
            min-width: 2.25rem;
            padding: 8px 12px;
            text-align: center;
            text-decoration: none;
            color: #374151;
            font-size: 14px;
            line-height: 1.25;
            background: #ffffff;
        }

        .process-pagination ul.pagination a:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .process-pagination ul.pagination li.active span {
            font-weight: 600;
            color: #ffffff;
            background: #2563eb;
        }

        .process-pagination ul.pagination li.disabled span {
            color: #9ca3af;
            cursor: default;
            background: #f9fafb;
        }
    </style>
</head>
<body>
    @php
        use App\Models\ProcessStatus;
    @endphp

    <h1>Контроль выполнения процессов</h1>

    @if ($processes->isEmpty())
        <div class="empty">Процессы формирования отчетов пока не запускались.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Дата процесса</th>
                    <th>Время запуска</th>
                    <th>Время выполнения</th>
                    <th>Идентификатор процесса</th>
                    <th>Статус процесса</th>
                    <th>Файл</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($processes as $process)
                    <tr @class(['failed' => $process->ps_id === ProcessStatus::FAILED])>
                        <td>{{ $process->rp_start_datetime?->toDateString() }}</td>
                        <td>{{ $process->rp_start_datetime?->format('H:i:s') }}</td>
                        <td>{{ $process->rp_exec_time !== null ? $process->rp_exec_time.' сек.' : '-' }}</td>
                        <td>{{ $process->rp_pid }}</td>
                        <td>{{ $process->status?->ps_name ?? '-' }}</td>
                        <td>
                            @if ($process->ps_id === ProcessStatus::COMPLETED && filled($process->rp_file_save_path))
                                <a href="{{ route('processes.download', $process) }}">
                                    {{ basename($process->rp_file_save_path) }}
                                </a>
                            @else
                                {{ $process->rp_file_save_path ? basename($process->rp_file_save_path) : '-' }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="process-pagination">
            {{ $processes->links('pagination::default') }}
        </div>
    @endif
</body>
</html>
