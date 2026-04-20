<!DOCTYPE html>
<html>
<head>
    <title>Detail Negara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f7, #ffffff);
            font-family: 'Poppins', sans-serif;
        }

        .container {
            max-width: 900px;
        }

        .card {
            border: none;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .flag {
            width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 15px;
        }

        h2 {
            font-weight: 700;
            margin-top: 20px;
        }

        .info {
            font-size: 18px;
            margin-top: 15px;
        }

        .btn-back {
            border-radius: 20px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container py-5">

<div class="card text-center">

    @if(isset($country['flags']['png']))
        <img src="{{ $country['flags']['png'] }}" class="flag">
    @endif

    <h2>{{ $country['name']['common'] }}</h2>

    <div class="info">
        🌍 <b>Region:</b> {{ $country['region'] ?? '-' }}
    </div>

    <div class="info">
        🏙️ <b>Capital:</b> {{ $country['capital'][0] ?? '-' }}
    </div>

    <div class="info">
        👥 <b>Population:</b> {{ number_format($country['population']) }}
    </div>

    <div class="info">
        💰 <b>Currency:</b> 
        {{ isset($country['currencies']) ? implode(', ', array_keys($country['currencies'])) : '-' }}
    </div>

    <a href="/" class="btn btn-secondary btn-back">⬅ Kembali</a>

</div>

</div>

</body>
</html>