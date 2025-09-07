<?php

declare(strict_types=1);

namespace App\Http\Controllers;

class HealthUpController
{
    public function __invoke()
    {
        $checks = [];
        $exception = null;

        try {
            // \Hypervel\Support\Facades\DB::connection()->select('SELECT 1');
            // $checks['db'] = 'UP';

            // \Hypervel\Support\Facades\Cache::put('health-check', 'OK', 60);
            // $checks['cache'] = 'UP';
        } catch (\Throwable $e) {
            if (app()->hasDebugModeEnabled()) {
                throw $e;
            }

            report($e);

            $exception = $e->getMessage();
        }

        return view('health-up', compact('checks', 'exception'));
    }
}
