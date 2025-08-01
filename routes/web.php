
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrackingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver; // Add this line

Route::get('/', [TrackingController::class, 'trackAndRedirect']);

Route::get('/track-pixel', function (Request $request) {
    if ($visitorId = $request->cookie('visitor_id')) {
        \App\Models\Visitor::where('id', $visitorId)->update([
            'screen_width' => $request->query('sw'),
            'screen_height' => $request->query('sh'),
            'ram' => $request->query('ram') ? $request->query('ram') * 1024 : null,
            'network_type' => $request->query('net')
        ]);
    }

    return response(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'))
        ->header('Content-Type', 'image/gif');
});

Route::get('/test-map', function() {
    $ip = '8.8.8.8'; // Test with Google's IP
    $location = Http::get("http://ip-api.com/json/{$ip}")->json();
    
    $manager = new Intervention\Image\ImageManager();
    $mapUrl = "https://maps.googleapis.com/maps/api/staticmap?" . http_build_query([
        'center' => "{$location['lat']},{$location['lon']}",
        'zoom' => 15,
        'size' => '600x300',
        'maptype' => 'roadmap',
        'markers' => "color:red|{$location['lat']},{$location['lon']}",
        'key' => env('GOOGLE_MAPS_KEY')
    ]);
    
    $filename = 'maps/test-'.md5(time()).'.jpg';
    Storage::disk('public')->put($filename, $manager->make($mapUrl)->encode('jpg'));
    
    return [
        'saved_to' => $filename,
        'full_path' => storage_path('app/public/'.$filename),
        'url' => asset("storage/$filename"),
        'map_data' => $location
    ];
});

// Create test file in routes/web.php
Route::get('/test-write', function() {
    $path = storage_path('app/public/test.txt');
    file_put_contents($path, 'test');
    return file_exists($path) ? 'Works' : 'Failed';
});

Route::get('/test-dir', function() {
    $path = storage_path('app/public/maps');
    if (!is_dir($path)) mkdir($path, 0755, true);
    return is_dir($path) ? 'Directory exists' : 'Failed';
});