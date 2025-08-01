<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     */
    protected $middleware = [
        // অন্যান্য middleware...

        \App\Http\Middleware\SecureRedirectMiddleware::class,
    ];

    // ... অন্য অংশ অপরিবর্তিত রাখুন
}