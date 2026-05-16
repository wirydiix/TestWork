<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create process statuses used by report execution logs.
     */
    public function up(): void
    {
        DB::beginTransaction();
        Schema::create('process_status', function (Blueprint $table): void {
            $table->id('ps_id');
            $table->string('ps_name')->unique();
        });

        DB::table('process_status')->insert([
            ['ps_name' => 'Запуск'],
            ['ps_name' => 'Завершен'],
            ['ps_name' => 'Ошибка'],
        ]);
        DB::commit();
    }

    /**
     * Drop process statuses.
     */
    public function down(): void
    {
        Schema::dropIfExists('process_status');
    }
};
