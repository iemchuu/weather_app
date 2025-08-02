<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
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

        .form-control:focus {
            border-color: #0984e3;
            box-shadow: 0 0 0 0.2rem rgba(116, 185, 255, 0.25);
        }

        .btn-weather {
            background: linear-gradient(45deg, #0984e3, #74b9ff);
            border: none;
            color: white;
            transition: transform 0.2s;
        }

        .btn-weather:hover {
            transform: translateY(-2px);
            color: white;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="weather-card p-5">
                    <div class="text-center mb-4">
                        <h1 class="display-4 text-primary">🌤️ Weather App</h1>
                        <p class="text-muted">Get current weather information for any city</p>
                    </div>

                    <!-- Display errors if any -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Weather form -->
                    <form action="{{ route('weather.get') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="city" class="form-label fw-bold">Enter City Name:</label>
                            <input type="text" class="form-control form-control-lg" id="city" name="city"
                                placeholder="e.g., Manila, New York, Tokyo" value="{{ old('city') }}" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-weather btn-lg">
                                🔍 Get Weather
                            </button>
                        </div>
                    </form>

                    <div class="mt-4 text-center">
                        <small class="text-muted">
                            Powered by OpenWeatherMap API
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>
