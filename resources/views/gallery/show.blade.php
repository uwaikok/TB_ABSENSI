<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{$galleryTitle}}</title>
</head>
<body>
    <h1>{{$galleryTitle}}</h1>
    <a href="{{ route('gallery.index') }}">Kembali ke Galeri</a>
    <hr>

    <h2>Informasi Foto</h2>
    <ul>
        <li>ID Foto:{{ $photo['id'] }}</li>
        <li>Judul:{{ $photo['title'] }}</li>
        <li>Fotografer: {{ $photo['photographer'] }}</li>
        <li>Tahun: {{ $photo['year'] }}</li>
    </ul>

    <p>Creator by HAJI RIFKI AHMAD DZULFIKRI</p>
</body>
</html>