<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{$galleryTitle}}</title>
</head>
<body>
    <h1>{{$galleryTitle}}</h1>

    @if (session('success'))
        <p style="color: green; border: 1px solid green; padding: 10px;">{{ session('success') }}</p>
    @endif

    <p>Total Foto dalam Galeri: {{$imageCount}}</p>
    <a href="{{ route('gallery.create') }}">+ Upload Foto Baru</a>
    <hr>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Foto</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($photosList as $photo)
            <tr>
                <td>{{ $photo['id'] }}</td>
                <td>{{ $photo['title'] }}</td>
                <td>{{ $photo['year'] }}</td>
                <td>
                    <a href="{{ route('gallery.show', $photo['id']) }}">Lihat Rincian</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>