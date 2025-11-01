<!DOCTYPE html>
<html>
<head>
    <title>Zoznam dielov</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/js/app.js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="p-4">
    <h1>Zoznam dielov</h1>

    <a href="{{ route('cars.index') }}" class="btn btn-secondary mb-3">Zoznam áut</a>
    <a href="{{ route('parts.create') }}" class="btn btn-success mb-3">+ Pridať diel</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div id="part-list" data-parts='@json($parts)' data-cars='@json($cars)'></div>
</body>
</html>