<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP - Misye</title>
</head>
<body>
    <h1>Hasil Latihan PHP</h1>
    
    <!-- Menampilkan Nama Panjang -->
    <p>Nama: {{ $nama }}</p>
    
    <!-- Menampilkan Seluruh Nilai -->
    <p>Daftar nilai:</p>
    <ul>
        @foreach ($nilai as $angka)
            <li>{{ $angka }}</li>
        @endforeach
    </ul>
    
    <!-- Menampilkan Rata-rata 2 angka desimal -->
    <p>Rata-rata: {{ number_format($rataRata, 2) }}</p>
    
    <!-- Menampilkan Status -->
    <p>Status: {{ $status }}</p>
</body>
</html>