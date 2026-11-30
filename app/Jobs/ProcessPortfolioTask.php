<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessPortfolioTask implements ShouldQueue
{
    use Queueable, InteractsWithQueue;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        Log::info('Queue ProcessPortfolioTask berhasil dijalankan.');
    }

    public function failed(Throwable $exception): void
    {
        Log::error('ProcessPortfolioTask gagal dijalankan.', [
            'message_id' => $this->job?->getJobId(),
            'error' => $exception->getMessage(),
        ]);
    }
}