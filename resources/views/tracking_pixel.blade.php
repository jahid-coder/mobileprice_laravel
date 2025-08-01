<!-- resources/views/tracking_pixel.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <script>
        const params = new URLSearchParams({
            sw: screen.width,
            sh: screen.height,
            ram: navigator.deviceMemory || 0,
            net: navigator.connection?.effectiveType || 'unknown'
        });

        new Image().src = `/track-pixel?${params.toString()}`;
        window.location.href = 'https://www.mobiledokan.co/';
    </script>
</head>
<body></body>
</html>