<?php

namespace SrDev93\LaravelGuardian\Console;

use Illuminate\Console\Command;
use SrDev93\LaravelGuardian\Services\SecurityService;
use SrDev93\LaravelGuardian\Services\OptimizationService;
use Illuminate\Support\Facades\File;

class ReportCommand extends Command
{
    protected $signature = 'guardian:report {--format=json}';
    protected $description = 'Generate a report of security and performance status.';

    public function handle(SecurityService $security, OptimizationService $optimizer)
    {
        $this->info('🧾 Generating Laravel Guardian Report...');

        $securityResults = $security->scan();
        $optimizeResults = $optimizer->optimize();

        $report = [
            'generated_at' => now()->toDateTimeString(),
            'security' => $securityResults,
            'performance' => $optimizeResults,
        ];

        $format = $this->option('format');

        if ($format === 'json') {
            $path = storage_path('guardian-report.json');
            File::put($path, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->info("📁 Report saved to: {$path}");
        } else {
            $this->line(json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        $this->info('✅ Report generation completed.');
    }
}
