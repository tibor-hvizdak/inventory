<!DOCTYPE html>
<html>
<head>
    <title>Zoznam áut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h1>Zoznam áut</h1>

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
                <th>Akcie</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cars as $car)
                <tr>
                    <td>{{ $car->name }}</td>
                    <td>{{ $car->registration_number }}</td>
                    <td>{{ $car->is_registered ? 'Áno' : 'Nie' }}</td>
                    <td>
                        <a href="{{ route('cars.edit', $car) }}" class="btn btn-warning btn-sm">Upraviť</a>
                        <form action="{{ route('cars.destroy', $car) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Naozaj vymazať?')">Vymazať</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Žiadne autá</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>