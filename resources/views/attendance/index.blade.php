<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$pageTitle ?? 'Daftar Absensi'}}</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fa; color: #333; margin: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .success-box, .error-box { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: bold; }
        .success-box { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error-box { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .btn { padding: 8px 15px; border-radius: 5px; cursor: pointer; border: none; font-weight: bold; margin-right: 5px; text-decoration: none; }
        .btn-primary { background-color: #3498db; color: white; }
        .btn-danger { background-color: #e74c3c; color: white; }
        /* NEW: Button untuk Search */
        .btn-search { background-color: #f39c12; color: white; }
        .btn-secondary { background-color: #bdc3c7; color: #2c3e50; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3498db; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        /* Warna Status */
        .status-Hadir { color: #2ecc71; font-weight: bold; }
        .status-Izin { color: #f1c40f; font-weight: bold; }
        .status-Sakit { color: #9b59b6; font-weight: bold; }
        .status-Alpha { color: #e74c3c; font-weight: bold; }
        /* NEW: Gaya Form Pencarian */
        .search-form { display: flex; margin-bottom: 20px; gap: 10px; }
        .search-form input[type="text"] { 
            flex-grow: 1; 
            padding: 10px; 
            border: 1px solid #ccc; 
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{$pageTitle ?? 'Daftar Absensi Mahasiswa'}}</h1>

        @if (session('success'))
            <div class="success-box">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="error-box">{{ session('error') }}</div>
        @endif

        {{-- Statistik Data yang Disesuaikan --}}
        <p>
            Total Catatan Absensi Mahasiswa: {{$totalFiltered ?? $totalRecords ?? 0}} @if(isset($searchQuery)) 
                (dari {{ $totalRecords ?? 0 }} total) 
            @endif
        </p>

        {{-- FORM PENCARIAN BARU --}}
        <form action="{{ route('attendance.index') }}" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Cari Nama atau Status Mahasiswa..." 
                   value="{{ $searchQuery ?? '' }}">
            <button type="submit" class="btn btn-search">Cari</button>
            @if(isset($searchQuery) && $searchQuery != '')
                <a href="{{ route('attendance.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
        
        <a href="{{ route('attendance.create') }}" class="btn btn-primary">+ Catat Absensi Baru</a>
        <hr style="border: 0; border-top: 1px solid #ccc; margin: 20px 0;">

        @if(isset($searchQuery) && $searchQuery != '')
            <p style="font-style: italic; color: #3498db;">Menampilkan hasil pencarian untuk: "<b>{{ $searchQuery }}</b>"</p>
        @endif

        {{-- Tabel Data --}}
        @if (count($recordsList ?? []) > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recordsList ?? [] as $record)
                    <tr>
                        <td>{{ $record['id'] }}</td>
                        <td>{{ $record['name'] }}</td>
                        <td>{{ $record['date'] }}</td>
                        <td class="status-{{ $record['status'] }}">{{ $record['status'] }}</td>
                        <td>
                            <a href="{{ route('attendance.show', $record['id']) }}">Detail</a> |
                            <a href="{{ route('attendance.edit', $record['id']) }}">Edit</a> |
                            <form action="{{ route('attendance.destroy', $record['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" style="padding: 5px 10px;" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center; margin-top: 20px;">
                @if(isset($searchQuery) && $searchQuery != '')
                    Tidak ditemukan data absensi Mahasiswa yang cocok dengan "{{ $searchQuery }}".
                @else
                    Belum ada catatan absensi Mahasiswa. Silakan tambahkan data baru.
                @endif
            </p>
        @endif
    </div>
</body>
</html>