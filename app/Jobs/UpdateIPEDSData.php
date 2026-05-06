<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use App\Console\Commands\FetchIPEDSData;
use Illuminate\Support\Facades\Artisan;

class UpdateIPEDSData implements ShouldQueue
{
    use Queueable;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds the job can run before timing out.
     */
    public int $timeout = 3600; // 1 hour

    /**
     * Create a new job instance.
     */
    public function __construct(
        private string $source = 'complete',
        private bool $forceUpdate = false
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('🔄 Starting IPEDS data update job...', [
                'source' => $this->source,
                'force_update' => $this->forceUpdate,
                'started_at' => now()
            ]);

            // Run the IPEDS fetch command
            $exitCode = Artisan::call('ipeds:fetch', [
                '--source' => $this->source
            ]);

            if ($exitCode === 0) {
                Log::info('✅ IPEDS data update completed successfully', [
                    'source' => $this->source,
                    'completed_at' => now()
                ]);
            } else {
                Log::error('❌ IPEDS data update failed', [
                    'source' => $this->source,
                    'exit_code' => $exitCode,
                    'completed_at' => now()
                ]);
            }

        } catch (\Exception $e) {
            Log::error('💥 IPEDS data update job failed', [
                'source' => $this->source,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'failed_at' => now()
            ]);
            
            throw $e; // Re-throw to trigger job failure handling
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::critical('🚨 IPEDS data update job failed permanently', [
            'source' => $this->source,
            'error' => $exception->getMessage(),
            'failed_at' => now()
        ]);
    }
}
