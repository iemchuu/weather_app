<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index()
    {
        return view('weather.index');
    }
    public function getWeather(Request $request)
    {
        //Validate the input
        $request->validate([
            'city' => 'required|string|max:255',
        ]);
        $city = $request->input('city');
        $apiKey = env('OPENWEATHER_API_KEY');
        //check if API key is set
        if(!$apiKey){
            return back()->withErrors('api_key', 'OpenWeather API key not found');
        }
        try {
            // Make API request to OpenWeatherMap
            $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
                'q' => $city,
                'appid' => $apiKey,
                'units' => 'metric' // For Celsius, use 'imperial' for Fahrenheit
            ]);

            // Check if the request was successful
            if ($response->successful()) {
                $weatherData = $response->json();
                dd($weatherData);
                // Extract relevant data
                $weather = [
                    'city' => $weatherData['name'],
                    'country' => $weatherData['sys']['country'],
                    'temperature' => round($weatherData['main']['temp']),
                    'feels_like' => round($weatherData['main']['feels_like']),
                    'description' => ucfirst($weatherData['weather'][0]['description']),
                    'humidity' => $weatherData['main']['humidity'],
                    'pressure' => $weatherData['main']['pressure'],
                    'wind_speed' => $weatherData['wind']['speed'],
                    'icon' => $weatherData['weather'][0]['icon']
                ];

                return view('weather.result', compact('weather'));
            } else {
                // Handle API errors
                $error = $response->json();
                return back()->withErrors(['city' => 'City not found or API error occurred']);
            }

        } catch (\Exception $e) {
            return back()->withErrors(['api' => 'Unable to fetch weather data. Please try again.']);
        }
    }
}
