<?php

namespace SrDev93\LaravelGuardian\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class OptimizationService
{
    public function optimize(): array
    {
        $results = [
            'info' => [],
            'warn' => [],
            'error' => [],
        ];

        try {
            Artisan::call('optimize:clear');
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');

            $results['info'][] = '✅ Config, route, and view caches updated successfully.';

            // Clean up old logs if needed
            $logPath = storage_path('logs');
            $maxSize = config('guardian.optimize.max_log_size_mb', 100) * 1024 * 1024;

            if (config('guardian.optimize.auto_clear_logs') && File::isDirectory($logPath)) {
                foreach (File::files($logPath) as $file) {
                    if ($file->getSize() > $maxSize) {
                        File::delete($file);
                        $results['warn'][] = "🧹 Deleted large log file: {$file->getFilename()}";
                    }
                }
            }

            $results['info'][] = '🚀 Optimization completed successfully.';

        } catch (\Throwable $e) {
            $results['error'][] = '❌ Optimization failed: ' . $e->getMessage();
        }

        return $results;
    }
}
