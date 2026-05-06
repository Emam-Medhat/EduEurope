<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Jobs\UpdateIPEDSData;
use Illuminate\Support\Facades\Log;

#[Signature('ipeds:sync {--force : Force update all data} {--source=complete : Data source to sync}')]
#[Description('Manage IPEDS data synchronization')]
class IPEDSSyncManager extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 IPEDS Sync Manager - Data Synchronization Hub');
        $this->newLine();

        $source = $this->option('source');
        $force = $this->option('force');

        $this->info("📊 Sync Configuration:");
        $this->line("   Source: {$source}");
        $this->line("   Force Update: " . ($force ? 'Yes' : 'No'));
        $this->newLine();

        // Show current statistics
        $this->showCurrentStats();

        // Dispatch the job
        $this->info('🔄 Dispatching IPEDS data update job...');
        
        try {
            UpdateIPEDSData::dispatch($source, $force);
            
            $this->info('✅ Job dispatched successfully!');
            $this->info('📋 The job will run in the background.');
            $this->info('📊 You can monitor the logs for progress.');
            
            if ($this->confirm('Would you like to run the job synchronously instead?')) {
                $this->info('⚡ Running job synchronously...');
                $job = new UpdateIPEDSData($source, $force);
                $job->handle();
                $this->info('✅ Job completed!');
            }

        } catch (\Exception $e) {
            $this->error('❌ Failed to dispatch job: ' . $e->getMessage());
            Log::error('IPEDS sync manager failed', [
                'error' => $e->getMessage(),
                'source' => $source,
                'force' => $force
            ]);
            return 1;
        }

        $this->newLine();
        $this->info('🎉 IPEDS sync process initiated successfully!');
        
        return 0;
    }

    private function showCurrentStats()
    {
        $this->info('📈 Current Database Statistics:');
        
        try {
            $universityCount = \App\Models\University::count();
            $ipedsCount = \App\Models\University::whereNotNull('ipeds_id')->count();
            $countryCount = \App\Models\Country::count();
            
            $this->line("   🏫 Total Universities: {$universityCount}");
            $this->line("   📊 IPEDS Universities: {$ipedsCount}");
            $this->line("   🌍 Countries: {$countryCount}");
            
            if ($ipedsCount > 0) {
                $percentage = round(($ipedsCount / $universityCount) * 100, 2);
                $this->line("   📈 IPEDS Coverage: {$percentage}%");
            }
            
            // Show last update time
            $lastUpdate = \App\Models\University::max('ipeds_data_updated_at');
            if ($lastUpdate) {
                $this->line("   ⏰ Last IPEDS Update: {$lastUpdate}");
            } else {
                $this->line("   ⏰ Last IPEDS Update: Never");
            }
            
        } catch (\Exception $e) {
            $this->warn("⚠️  Could not fetch statistics: {$e->getMessage()}");
        }
        
        $this->newLine();
    }
}
