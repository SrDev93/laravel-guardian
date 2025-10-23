<?php

namespace SrDev93\LaravelGuardian\Console;

use Illuminate\Console\Command;
use SrDev93\LaravelGuardian\Services\SecurityService;

class ScanSecurityCommand extends Command
{
    protected $signature = 'guardian:scan-security';
    protected $description = 'Scan your Laravel app for common security issues.';

    public function handle(SecurityService $security)
    {
        $this->info('🔍 Scanning for security issues...');

        $results = $security->scan();

        foreach ($results as $status => $messages) {
            foreach ($messages as $msg) {
                $this->{$status}($msg);
            }
        }

        $this->newLine();
        $this->info('✅ Scan completed.');
    }
}
