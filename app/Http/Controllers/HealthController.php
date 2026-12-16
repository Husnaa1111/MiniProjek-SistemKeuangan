<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $driver = config('database.default');

        try {
            DB::connection()->getPdo();

            return response()->json([
                'status' => 'ok',
                'app' => config('app.name'),
                'database' => 'connected',
                'driver' => $driver,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => 'degraded',
                'app' => config('app.name'),
                'database' => 'error',
                'driver' => $driver,
                'message' => config('app.debug') ? $e->getMessage() : 'Database connection failed.',
            ], 500);
        }
    }
}
