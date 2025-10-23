<?php

namespace SrDev93\LaravelGuardian\Console;

use Illuminate\Console\Command;
use SrDev93\LaravelGuardian\Services\OptimizationService;

class OptimizeCommand extends Command
{
    protected $signature = 'guardian:optimize';
    protected $description = 'Optimize the Laravel application for better performance.';

    public function handle(OptimizationService $optimizer)
    {
        $this->info('🚀 Running Laravel Guardian Optimization...');

        $stats = $optimizer->optimize();

        $this->newLine();

        foreach ($stats as $status => $messages) {
            foreach ($messages as $msg) {
                $this->{$status}($msg);
            }
        }

        $this->newLine();
        $this->info('✅ Optimization completed successfully.');
    }
}
