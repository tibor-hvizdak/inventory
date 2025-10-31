<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <title>Inventár Auto-dielov</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="d-flex flex-column align-items-center justify-content-center vh-100 text-center">

    <h1 class="mb-5 fw-bold">Inventár Auto-dielov</h1>

    <div class="d-flex gap-4">
        <a href="{{ route('cars.index') }}" class="text-decoration-none">
            <div class="card shadow p-4" style="width: 18rem;">
                <h4 class="mb-3">🚗 Autá</h4>
                <p>Zobraziť, pridať alebo upraviť autá v systéme.</p>
            </div>
        </a>

        <a href="{{ route('parts.index') }}" class="text-decoration-none">
            <div class="card shadow p-4" style="width: 18rem;">
                <h4 class="mb-3">🔩 Diely</h4>
                <p>Spravuj diely priradené ku konkrétnym autám.</p>
            </div>
        </a>
    </div>

</body>
</html>