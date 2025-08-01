<?php

namespace App\Services;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Stevebauman\Location\Facades\Location;
use Jenssegers\Agent\Agent;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;

class VisitorService
{
    public function track(Request $request)
    {
        $agent = new Agent();
        $ip = $request->ip();

        $location = $this->getEnhancedLocation($ip);
        $mapImage = $this->generateMapImage($location['latitude'], $location['longitude']);

        $visitorData = [
            'ip_address' => $ip,
            'user_agent' => $request->userAgent(),
            'referrer' => $request->header('referer'),
            'device_type' => $agent->deviceType(),
            'device_brand' => $this->detectDeviceBrand($agent->device()),
            'device_model' => $agent->device(),
            'browser' => $agent->browser(),
            'os' => $agent->platform(),
            'storage_capacity' => $this->detectStorageCapacity($request->userAgent()),
            'country' => $location['country'],
            'city' => $location['city'],
            'region' => $location['region'],
            'latitude' => $location['latitude'],
            'longitude' => $location['longitude'],
            'map_image' => $mapImage,
            'isp' => $location['isp'],
            'asn' => $location['asn'],
            'device_details' => json_encode([
                'is_mobile' => $agent->isMobile(),
                'is_tablet' => $agent->isTablet(),
                'is_desktop' => $agent->isDesktop(),
                'screen_resolution' => 'Client-side',
                'ram' => 'Client-side',
                'cpu_cores' => 'Client-side'
            ]),
            'cookies' => json_encode($request->cookie())
        ];

        // Store in DB
         $visitor = Visitor::create($visitorData);

        return $visitor;
    }

    private function getEnhancedLocation($ip)
    {
        $response = Http::get("http://ip-api.com/json/{$ip}?fields=status,country,regionName,city,lat,lon,isp,as");

        if ($response->successful()) {
            $data = $response->json();
            return [
                'country' => $data['country'] ?? null,
                'city' => $data['city'] ?? null,
                'region' => $data['regionName'] ?? null,
                'latitude' => $data['lat'] ?? null,
                'longitude' => $data['lon'] ?? null,
                'isp' => $data['isp'] ?? null,
                'asn' => $data['as'] ?? null
            ];
        }

        // Fallback location
        $basic = Location::get($ip);
        return [
            'country' => $basic->countryName ?? null,
            'city' => $basic->cityName ?? null,
            'region' => $basic->regionName ?? null,
            'latitude' => $basic->latitude ?? null,
            'longitude' => $basic->longitude ?? null,
            'isp' => null,
            'asn' => null
        ];
    }


// ...
private function generateMapImage($lat, $lng)
{
    if (!$lat || !$lng) return null;

    $manager = new ImageManager(new Driver()); // Explicit GD driver
    
    $mapUrl = "https://maps.googleapis.com/maps/api/staticmap?" . http_build_query([
        'center' => "$lat,$lng",
        'zoom' => 15,
        'size' => '600x300',
        'maptype' => 'roadmap',
        'markers' => "color:red|$lat,$lng",
        'key' => env('GOOGLE_MAPS_KEY')
    ]);

    $filename = 'maps/'.md5($lat.$lng.time()).'.jpg';
    $image = $manager->make(file_get_contents($mapUrl));
    Storage::put($filename, $image->toJpeg());
    
    return $filename;
}


    private function detectDeviceBrand($device)
    {
        $brands = [
            'iPhone' => 'Apple',
            'iPad' => 'Apple',
            'SM-' => 'Samsung',
            'Galaxy' => 'Samsung',
            'Redmi' => 'Xiaomi',
            'Mi ' => 'Xiaomi',
            'HUAWEI' => 'Huawei',
            'Honor' => 'Huawei',
            'OPPO' => 'OPPO',
            'Vivo' => 'Vivo'
        ];

        foreach ($brands as $keyword => $brand) {
            if (stripos($device, $keyword) !== false) {
                return $brand;
            }
        }

        return null;
    }

    private function detectStorageCapacity($userAgent)
    {
        if (preg_match('/(\d+)GB/i', $userAgent, $matches)) {
            return (int)$matches[1];
        } elseif (preg_match('/(\d+)MB/i', $userAgent, $matches)) {
            return round($matches[1] / 1024, 1); // Convert MB to GB
        }

        return null;
    }

    private function detectManufacturer($device)
    {
        return $this->detectDeviceBrand($device);
    }
}
