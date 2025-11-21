<!DOCTYPE html>
<html>
<head>
    <title>Import Excel</title>
</head>
<body>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" accept=".xlsx">
        <button type="submit">Import</button>
    </form>
</body>
</html>