<!DOCTYPE html>
<html>
<head>
    <title>Cars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h1>Zoznam áut</h1>

    <p>Zoznam všetkých áut</p>

    <a href="{{ route('cars.create') }}" class="btn btn-success mb-3">+ Pridať auto</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

     <table class="table table-striped">
        <thead>
            <tr>
                <th>Názov</th>
                <th>EČV</th>
                <th>Registrované</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cars as $car)
                <tr>
                    <td>{{ $car->name }}</td>
                    <td>{{ $car->registration_number }}</td>
                    <td>{{ $car->is_registered ? 'Áno' : 'Nie' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Žiadne autá neboli nájdené.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>