<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Services\VisitorService;

class TrackingController extends Controller
{
    public function __construct(
        protected VisitorService $visitorService
    ) {}

    public function trackAndRedirect(Request $request)
    {
        $visitor = $this->visitorService->track($request); // Already creates & returns Visitor model

        return response()
            ->view('tracking_pixel', ['visitorId' => $visitor->id])
            ->withCookie(cookie('visitor_id', $visitor->id, 60))
            ->withCookie(cookie('tracking_time', now()->toDateTimeString(), 60));
    }
}
