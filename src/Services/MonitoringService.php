<?php

namespace SrDev93\LaravelGuardian\Services;

use Illuminate\Support\Facades\File;
use SrDev93\LaravelGuardian\Models\GuardianLog;

class MonitoringService
{
    protected string $logFile;

    public function __construct()
    {
        $this->logFile = storage_path('logs/laravel.log');
    }

    /**
     * Watch for new errors in laravel.log
     */
    public function watch()
    {
        if (!File::exists($this->logFile)) {
            return ['error' => 'Laravel log file not found.'];
        }

        $content = File::get($this->logFile);

        // Detect last lines containing error patterns
        preg_match_all('/\[(\d{4}-\d{2}-\d{2}.*?)\].*?(ERROR|CRITICAL|ALERT): (.*)/', $content, $matches, PREG_SET_ORDER);

        $notifications = [];

        foreach ($matches as $match) {
            $time = $match[1];
            $level = strtolower($match[2]);
            $message = trim($match[3]);

            // Prevent duplicate entries
            $exists = GuardianLog::where('message', $message)
                ->where('created_at', '>', now()->subDay())
                ->exists();

            if (!$exists) {
                GuardianLog::create([
                    'level' => $level,
                    'category' => 'system',
                    'message' => $message,
                ]);

                $notifications[] = [
                    'level' => $level,
                    'message' => $message,
                    'time' => $time,
                ];
            }
        }

        return $notifications;
    }
}
