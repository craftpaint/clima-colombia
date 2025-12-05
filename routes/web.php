<?php

use Illuminate\Support\Facades\Http;

Route::get('/test-weather', function () {

    $lat = 4.7110;   // Bogotá
    $lon = -74.0721;

    $apiKey = config('services.openweather.key');

    $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
        'lat' => $lat,
        'lon' => $lon,
        'appid' => $apiKey,
        'units' => 'metric',
        'lang' => 'es'
    ]);

    return $response->json();
});
