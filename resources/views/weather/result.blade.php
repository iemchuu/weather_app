<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Result - {{ $weather['city'] }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
        }

        .weather-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .temperature {
            font-size: 4rem;
            font-weight: bold;
            color: #0984e3;
        }

        .weather-icon {
            width: 100px;
            height: 100px;
        }

        .weather-detail {
            background: rgba(116, 185, 255, 0.1);
            border-radius: 10px;
            padding: 15px;
            margin: 10px 0;
        }

        .btn-back {
            background: linear-gradient(45deg, #636e72, #2d3436);
            border: none;
            color: white;
            transition: transform 0.2s;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            color: white;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="weather-card p-5">
                    <!-- Header -->
                    <div class="text-center mb-4">
                        <h1 class="display-5 text-primary mb-2">
                            📍 {{ $weather['city'] }}, {{ $weather['country'] }}
                        </h1>
                        <p class="text-muted">Current Weather Conditions</p>
                    </div>

                    <!-- Main weather display -->
                    <div class="row align-items-center mb-4">
                        <div class="col-md-6 text-center">
                            <img src="https://openweathermap.org/img/wn/{{ $weather['icon'] }}@2x.png"
                                alt="{{ $weather['description'] }}" class="weather-icon mb-2">
                            <div class="temperature">{{ $weather['temperature'] }}°C</div>
                            <p class="lead text-muted">{{ $weather['description'] }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="weather-detail">
                                <h5>🌡️ Feels Like</h5>
                                <p class="mb-0 fs-4">{{ $weather['feels_like'] }}°C</p>
                            </div>
                            <div class="weather-detail">
                                <h5>💧 Humidity</h5>
                                <p class="mb-0 fs-4">{{ $weather['humidity'] }}%</p>
                            </div>
                        </div>
                    </div>

                    <!-- Additional details -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="weather-detail">
                                <h5>🌪️ Wind Speed</h5>
                                <p class="mb-0 fs-5">{{ $weather['wind_speed'] }} m/s</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="weather-detail">
                                <h5>📊 Pressure</h5>
                                <p class="mb-0 fs-5">{{ $weather['pressure'] }} hPa</p>
                            </div>
                        </div>
                    </div>

                    <!-- Back button -->
                    <div class="text-center mt-4">
                        <a href="{{ route('weather.index') }}" class="btn btn-back btn-lg">
                            ← Search Another City
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>
