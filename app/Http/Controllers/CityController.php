<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::orderBy('name')->get();
        return view('cities.index', compact('cities'));
    }

    public function create()
    {
        return view('cities.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'lat'  => 'required|numeric|between:-90,90',
            'lon'  => 'required|numeric|between:-180,180',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('cities', 'public');
            $data['image_path'] = $path;
        }

        City::create($data);

        return redirect()->route('cities.index')->with('success','Ciudad registrada correctamente.');
    }

    public function show(City $city)
    {
        return view('cities.show', compact('city'));
    }

    public function weather(City $city)
    {
        $key = env('OPENWEATHER_API_KEY');
        if (!$key) {
            return response()->json(['error'=>'API key no configurada'],500);
        }

        $cacheKey = "weather_{$city->id}";
        $data = Cache::remember($cacheKey, 600, function() use ($city, $key) {
            try {
                $resp = Http::timeout(10)->get('https://api.openweathermap.org/data/2.5/weather', [
                    'lat'=>$city->lat,
                    'lon'=>$city->lon,
                    'appid'=>$key,
                    'units'=>'metric',
                    'lang'=>'es'
                ]);

                if ($resp->failed()) {
                    Log::error('OpenWeather failed', ['city'=>$city->id,'status'=>$resp->status()]);
                    return null;
                }

                return $resp->json();
            } catch (\Exception $e) {
                Log::error('Error contacting OpenWeather', ['message'=>$e->getMessage()]);
                return null;
            }
        });

        if (!$data) return response()->json(['error'=>'No se pudo obtener el clima'],500);
        return response()->json($data);
    }
}
