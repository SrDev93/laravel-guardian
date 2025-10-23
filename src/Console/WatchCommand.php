<?php

namespace SrDev93\LaravelGuardian\Console;

use Illuminate\Console\Command;
use SrDev93\LaravelGuardian\Services\MonitoringService;
use SrDev93\LaravelGuardian\Services\NotificationService;

class WatchCommand extends Command
{
    protected $signature = 'guardian:watch {--once}';
    protected $description = 'Watch Laravel logs and send notifications for new errors.';

    public function handle(MonitoringService $monitor, NotificationService $notify)
    {
        $this->info('👁️ Laravel Guardian Watcher started...');

        do {
            $notifications = $monitor->watch();

            foreach ($notifications as $n) {
                $msg = "⚠️ *New {$n['level']} Detected*\n"
                    . "`{$n['message']}`\n"
                    . "🕒 {$n['time']}";

                $notify->sendTelegram($msg);
                $notify->sendEmail("Laravel Guardian Alert", strip_tags($msg));

                $this->warn("{$n['level']}: {$n['message']}");
            }

            if ($this->option('once')) {
                break;
            }

            sleep(10); // check every 10 seconds
        } while (true);
    }
}
