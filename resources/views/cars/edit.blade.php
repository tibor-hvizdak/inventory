<!DOCTYPE html>
<html>
<head>
    <title>Upraviť auto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h1>Upraviť auto</h1>

    <form action="{{ route('cars.update', $car) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Názov</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $car->name }}" required>
        </div>

        <div class="mb-3">
            <label for="is_registered" class="form-label">Registrované?</label>
            <select name="is_registered" id="is_registered" class="form-select" required>
                <option value="0" {{ !$car->is_registered ? 'selected' : '' }}>Nie</option>
                <option value="1" {{ $car->is_registered ? 'selected' : '' }}>Áno</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="registration_number" class="form-label">EČV</label>
            <input type="text" name="registration_number" id="registration_number" class="form-control" value="{{ $car->registration_number }}">
        </div>

        <button type="submit" class="btn btn-primary">Uložiť zmeny</button>
        <a href="{{ route('cars.index') }}" class="btn btn-secondary">Späť</a>
    </form>
</body>
</html>