<!DOCTYPE html>
<html>
<head>
    <title>Pridať auto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Pridať auto</h1>

<a href="{{ route('cars.create') }}" class="btn btn-success mb-3">+ Pridať auto</a>

<form action="{{ route('cars.store') }}" method="POST" class="mt-3">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Názov</label>
        <input type="text" name="name" id="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="is_registered" class="form-label">Registrované?</label>
        <select name="is_registered" id="is_registered" class="form-select" required>
            <option value="0">Nie</option>
            <option value="1">Áno</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="registration_number" class="form-label">EČV</label>
        <input type="text" name="registration_number" id="registration_number" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Uložiť</button>
    <a href="{{ route('cars.index') }}" class="btn btn-secondary">Späť</a>
</form>

</body>
</html>