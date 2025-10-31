<!DOCTYPE html>
<html>
<head>
    <title>Pridať diel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Pridať diel</h1>

<form action="{{ route('parts.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Názov</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Sériové číslo</label>
        <input type="text" name="serialnumber" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Auto</label>
        <select name="car_id" class="form-select" required>
            <option value="">-- Vyber auto --</option>
            @foreach ($cars as $car)
                <option value="{{ $car->id }}">{{ $car->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Uložiť</button>
    <a href="{{ route('parts.index') }}" class="btn btn-secondary">Späť</a>
</form>

</body>
</html>