<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class CleanupExpiredTokens extends Command
{
    protected $signature = 'tokens:cleanup';
    protected $description = 'Remove expired blacklisted JWT tokens from Redis';


    /**
     * Execute the console command.
     */
    public function handle()
    {
        $keys = Redis::keys('blacklist:*');

        $count = 0;

        foreach ($keys as $key) {
            if (Redis::ttl($key) <= 0) {
                Redis::del($key);
                $count++;
            }
        }

        $this->info("Cleaned up {$count} expired tokens.");
    }
}
