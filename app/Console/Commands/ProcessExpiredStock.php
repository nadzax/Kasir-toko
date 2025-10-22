<?php

namespace App\Console\Commands;

use App\Http\Controllers\StokController;
use Illuminate\Console\Command;

class ProcessExpiredStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:process-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process expired stock items automatically';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $controller = new StokController();
            $processedCount = $controller->autoProcessExpired();
            
            $this->info("Successfully processed {$processedCount} expired items.");
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Failed to process expired items: " . $e->getMessage());
            
            return Command::FAILURE;
        }
    }
}