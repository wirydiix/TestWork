<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Describes the current status of a report generation process.
 */
class ProcessStatus extends Model
{
    public const STARTED = 1;

    public const COMPLETED = 2;

    public const FAILED = 3;

    protected $table = 'process_status';

    protected $primaryKey = 'ps_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'ps_id',
        'ps_name',
    ];

    /**
     * Get report processes with this status.
     *
     * @return HasMany<ReportProcess, $this>
     */
    public function reportProcesses(): HasMany
    {
        return $this->hasMany(ReportProcess::class, 'ps_id', 'ps_id');
    }
}
