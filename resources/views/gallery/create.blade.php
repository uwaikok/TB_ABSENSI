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

    @if ($errors->any())
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 20px;">
            <p>Mohon perbaiki kesalahan berikut:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('gallery.store') }}" method="POST">
        @csrf

        <label for="title">Judul Foto:</label><br>
        <input type="text" id="title" name="title" value="{{ old('title') }}" required><br><br>

        <label for="photographer">Nama Fotografer:</label><br>
        <input type="text" id="photographer" name="photographer" value="{{ old('photographer') }}" required><br><br>

        <label for="year">Tahun Pengambilan:</label><br>
        <input type="number" id="year" name="year" min="1900" max="{{ date('Y') }}" value="{{ old('year') }}" required><br><br>

        <button type="submit">Upload Foto (Create)</button>
    </form>
</body>
</html>