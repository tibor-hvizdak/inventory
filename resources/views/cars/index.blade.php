<!DOCTYPE html>
<html>
<head>
    <title>Zoznam áut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/js/app.js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="p-4">
    <h1>Zoznam áut</h1>

    <a href="{{ route('parts.index') }}" class="btn btn-secondary mb-3">Zoznam dielov</a>
    <a href="{{ route('cars.create') }}" class="btn btn-success mb-3">+ Pridať auto</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

   <div id="car-list" data-cars='@json($cars)'></div>
</body>
</html>