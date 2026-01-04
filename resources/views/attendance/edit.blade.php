<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$pageTitle}}</title>
    <style>
        /* Gaya Umum */
        body { font-family: Arial, sans-serif; background-color: #f4f7fa; color: #333; margin: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        hr { border: 0; border-top: 1px solid #ccc; margin: 20px 0; }
        
        /* Gaya Link dan Tombol Kembali */
        a { color: #3498db; text-decoration: none; }
        .btn-back { background-color: #bdc3c7; color: #2c3e50; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block; margin-bottom: 20px; font-weight: bold; }
        
        /* Gaya Form Input */
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        input[type="text"], input[type="date"], select { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-size: 16px; }
        
        /* Gaya Tombol Submit */
        .btn-submit { background-color: #f39c12; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; transition: background-color 0.3s; }
        .btn-submit:hover { background-color: #e67e22; }

        /* Gaya Kotak Error */
        .error-box { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .error-box ul { list-style: disc; margin-left: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{$pageTitle}}</h1>
        <a href="{{ route('attendance.index') }}" class="btn-back">Kembali ke Daftar Absensi</a>
        <hr>

        {{-- Penanganan Error Validasi --}}
        @if ($errors->any())
            <div class="error-box">
                <p>Mohon perbaiki kesalahan berikut:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulir Edit --}}
        <form action="{{ route('attendance.update', $record['id']) }}" method="POST">
            @csrf
            {{-- Menggunakan metode PUT untuk operasi Update --}}
            @method('PUT') 

            <label for="name">Nama Mahasiswa:</label>
            {{-- old() digunakan untuk retensi nilai jika validasi gagal --}}
            {{-- $record['name'] digunakan sebagai nilai default --}}
            <input type="text" id="name" name="name" value="{{ old('name', $record['name']) }}" required>

            <label for="date">Tanggal Absensi:</label>
            <input type="date" id="date" name="date" value="{{ old('date', $record['date']) }}" required>

            <label for="status">Status Kehadiran:</label>
            <select id="status" name="status" required>
                <option value="">-- Pilih Status --</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" 
                        {{ old('status', $record['status']) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-submit">Simpan Perubahan (Update)</button>
        </form>
    </div>
</body>
</html>