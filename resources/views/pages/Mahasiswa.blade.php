<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    @extends('layouts.master')
    @section('content')
    <div class="container mt-3">
    <h2>Daftar Mahasiswa</h2>
    <ul>
        @foreach ($mahasiswa as $nama)
            <li>{{ $nama }}</li>
        @endforeach
    </ul>
    @endsection
</div>
</body>
</html>