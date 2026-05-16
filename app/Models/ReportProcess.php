<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Stores execution metadata for a product report generation process.
 */
class ReportProcess extends Model
{
    protected $table = 'report_process';

    protected $primaryKey = 'rp_id';

    public $timestamps = false;

    protected $fillable = [
        'rp_pid',
        'rp_start_datetime',
        'rp_exec_time',
        'ps_id',
        'rp_file_save_path',
    ];

    /**
     * Get the status assigned to this report process.
     *
     * @return BelongsTo<ProcessStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(ProcessStatus::class, 'ps_id', 'ps_id');
    }

    /**
     * Get attribute casts for the model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rp_start_datetime' => 'datetime',
            'rp_exec_time' => 'decimal:3',
        ];
    }
}
