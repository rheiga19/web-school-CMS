<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Services\ActivityLogService;

class ClearActivityLogs extends Command
{
    protected $signature = 'logs:clear-activity {--days=7 : Jumlah hari untuk menyimpan log}';

    protected $description = 'Hapus log aktivitas yang lebih lama dari jumlah hari yang ditentukan';

    public function handle()
    {
        $days = $this->option('days');
        $date = Carbon::now()->subDays($days);
        
        $count = ActivityLog::where('created_at', '<', $date)->delete();
        
        ActivityLogService::log("Menghapus {$count} log aktivitas yang lebih lama dari {$days} hari", 'system');
        
        $this->info("{$count} log aktivitas yang lebih lama dari {$days} hari telah dihapus.");
        
        return 0;
    }
}
