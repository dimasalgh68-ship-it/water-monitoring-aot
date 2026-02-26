<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SensorReading;
use App\Models\Alert;
use Carbon\Carbon;

class CleanupOldSensorData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'monitoring:cleanup {--days=30 : Number of days to keep}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup old sensor readings and resolved alerts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $cutoffDate = Carbon::now()->subDays($days);

        $this->info("Cleaning up data older than {$days} days (before {$cutoffDate->toDateString()})...");

        // Delete old sensor readings
        $readingsDeleted = SensorReading::where('created_at', '<', $cutoffDate)->delete();
        $this->info("Deleted {$readingsDeleted} old sensor readings.");

        // Delete old resolved alerts
        $alertsDeleted = Alert::where('is_resolved', true)
            ->where('resolved_at', '<', $cutoffDate)
            ->delete();
        $this->info("Deleted {$alertsDeleted} old resolved alerts.");

        $this->info('Cleanup completed successfully!');

        return Command::SUCCESS;
    }
}
