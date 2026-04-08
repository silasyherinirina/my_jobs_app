<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Job;
use Carbon\Carbon;

class CloseExpiredJobs extends Command
{
    // 👇 REQUIRED (this is the command name)
    protected $signature = 'jobs:close-expired';

    // 👇 Optional but recommended
    protected $description = 'Close expired job listings';

    public function handle()
    {
        Job::where('status', 'open')
            ->where('expires_at', '<=', Carbon::now())
            ->update(['status' => 'closed']);

        $this->info('Expired jobs closed successfully.');

        return 0;
    }
}