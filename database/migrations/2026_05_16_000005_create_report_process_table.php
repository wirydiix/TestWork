<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create report process execution log table.
     */
    public function up(): void
    {
        Schema::create('report_process', function (Blueprint $table): void {
            $table->id('rp_id');
            $table->unsignedInteger('rp_pid');
            $table->dateTime('rp_start_datetime');
            $table->decimal('rp_exec_time', 10, 3)->nullable();
            $table->unsignedSmallInteger('ps_id');
            $table->text('rp_file_save_path')->nullable();

            $table->foreign('ps_id')
                ->references('ps_id')
                ->on('process_status')
                ->restrictOnDelete();

            $table->index(
                ['rp_start_datetime', 'rp_id'],
                'report_process_started_id_idx'
            );
            $table->index('ps_id', 'report_process_status_idx');
        });
    }

    /**
     * Drop report process execution logs.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_process');
    }
};
