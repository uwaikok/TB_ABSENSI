<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$pageTitle}}</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fa; color: #333; margin: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        a { color: #3498db; text-decoration: none; }
        .detail-list { list-style: none; padding: 0; }
        .detail-list li { background: #ecf0f1; padding: 15px; margin-bottom: 10px; border-left: 5px solid #3498db; border-radius: 4px; font-size: 16px; }
        .detail-list strong { display: inline-block; width: 120px; color: #2c3e50; }
        .btn-action { background-color: #f39c12; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 10px; font-weight: bold; }
        .btn-back { background-color: #bdc3c7; color: #2c3e50; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block; margin-bottom: 20px; font-weight: bold; }
        /* Warna Status */
        .status-Hadir { color: #2ecc71; font-weight: bold; }
        .status-Izin { color: #f1c40f; font-weight: bold; }
        .status-Sakit { color: #9b59b6; font-weight: bold; }
        .status-Alpha { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{$pageTitle}}</h1>
        <a href="{{ route('attendance.index') }}" class="btn-back">Kembali ke Daftar Absensi</a>
        <hr style="border: 0; border-top: 1px solid #ccc; margin: 20px 0;">

        <h2>Informasi Kehadiran Mahasiswa</h2>
        <ul class="detail-list">
            <li><strong>ID Absensi:</strong> {{ $record['id'] }}</li>
            <li><strong>Nama Mahasiswa:</strong> {{ $record['name'] }}</li>
            <li><strong>Tanggal:</strong> {{ $record['date'] }}</li>
            <li>
                <strong>Status:</strong> 
                <span class="status-{{ $record['status'] }}">{{ $record['status'] }}</span>
            </li>
        </ul>

        <a href="{{ route('attendance.edit', $record['id']) }}" class="btn-action">Edit Absensi Ini</a>
    </div>
</body>
</html>