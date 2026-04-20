<!DOCTYPE html>
<html>
<head>
    <title>Country Explorer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            font-family: 'Poppins', sans-serif;
            color: #fff;
        }

        h1 {
            font-weight: 700;
            font-size: 42px;
        }

        .search-box {
            border-radius: 50px;
            padding: 15px 25px;
            font-size: 16px;
            border: none;
            width: 400px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            background: #ffffff;
            color: #000;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
        }

        .flag-img {
            height: 160px;
            object-fit: cover;
        }

        .country-name {
            font-size: 20px;
            font-weight: 600;
        }

        .btn-modern {
            border-radius: 25px;
            padding: 8px 20px;
        }

        .empty-state {
            text-align: center;
            margin-top: 60px;
        }

        .empty-state h3 {
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container text-center py-5">

    <h1 class="mb-4">🌍 Country Explorer</h1>

    <!-- SEARCH -->
    <form method="GET" class="mb-5">
        <input 
            type="text" 
            name="search" 
            class="search-box"
            placeholder="Cari negara..."
            value="{{ request('search') }}"
        >
    </form>

    <!-- DATA -->
    <div class="row g-4 justify-content-center">

    @if(is_array($countries) && count($countries) > 0)

        @foreach($countries as $c)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card">

                    @if(isset($c['flags']['png']))
                        <img src="{{ $c['flags']['png'] }}" class="flag-img w-100">
                    @endif

                    <div class="card-body">
                        <div class="country-name">
                            {{ $c['name']['common'] ?? '-' }}
                        </div>

                        <p class="text-muted">
                            {{ $c['region'] ?? '-' }}
                        </p>

                        <a href="{{ route('countries.detail', urlencode($c['name']['common'] ?? '')) }}" 
                           class="btn btn-primary btn-modern">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

    @else

        <!-- EMPTY STATE -->
        <div class="empty-state">
            <h3>😢 Data tidak ditemukan</h3>
            <p>Coba cari negara lain</p>
        </div>

    @endif

    </div>

</div>

</body>
</html>