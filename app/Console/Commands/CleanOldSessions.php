<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ActiveSession;

class CleanOldSessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sessions:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean old active sessions (older than 10 minutes)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $deletedCount = ActiveSession::cleanOldSessions();
        
        $this->info("Cleaned {$deletedCount} old sessions.");
        
        return Command::SUCCESS;
    }
}