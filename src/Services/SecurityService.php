<?php

namespace SrDev93\LaravelGuardian\Services;

use Illuminate\Support\Facades\File;

class SecurityService
{
    public function scan(): array
    {
        $issues = [
            'error' => [],
            'warn' => [],
            'info' => [],
        ];

        // 1. Check .env exposure
        if (file_exists(base_path('.env')) && app()->environment('production')) {
            $env = file_get_contents(base_path('.env'));
            if (str_contains($env, 'APP_DEBUG=true')) {
                $issues['warn'][] = 'APP_DEBUG=true detected in production.';
            }
        }

        // 2. Check permissions
        $paths = ['storage', 'bootstrap/cache'];
        foreach ($paths as $path) {
            $full = base_path($path);
            if (file_exists($full)) {
                $perms = substr(sprintf('%o', fileperms($full)), -3);
                if ($perms === '777') {
                    $issues['warn'][] = "Insecure permission detected on {$path} ({$perms})";
                }
            }
        }

        // 3. Check dangerous files
        foreach (['.git', 'phpinfo.php', '.env.bak'] as $file) {
            if (file_exists(base_path($file))) {
                $issues['error'][] = "Dangerous file detected: {$file}";
            }
        }

        return $issues;
    }
}
