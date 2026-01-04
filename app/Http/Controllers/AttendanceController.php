<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str; // PENTING untuk fungsi pencarian

class AttendanceController extends Controller
{
    // Data inisial (Simulasi data absensi awal)
    protected $initialRecords = [
        1 => ['id' => 1, 'name' => 'Haji Rifki', 'date' => '2025-12-16', 'status' => 'Hadir'],
        2 => ['id' => 2, 'name' => 'Dzulfikri', 'date' => '2025-12-15', 'status' => 'Izin'],
    ];

    /**
     * Memuat data absensi dari Session atau data inisial.
     */
    protected function getRecords()
    {
        $records = Session::get('attendance_records', $this->initialRecords);
        return $records;
    }

    /**
     * Menyimpan data absensi ke Session.
     */
    protected function setRecords(array $records)
    {
        Session::put('attendance_records', $records);
    }

    // ===================================
    // R E A D  A L L (Index) & S E A R C H
    // ===================================
    public function index(Request $request)
    {
        $recordsList = $this->getRecords();
        $pageTitle = "Data Absensi Mahasiswa"; 
        $totalRecords = count($recordsList);

        $searchQuery = $request->query('search');

        if ($searchQuery) {
            $queryLower = strtolower($searchQuery);

            // Filter data (Pencarian berdasarkan Nama atau Status)
            $filteredRecords = array_filter($recordsList, function ($record) use ($queryLower) {
                $nameLower = strtolower($record['name']);
                $statusLower = strtolower($record['status']);

                // Menggunakan fungsi Str::contains untuk pencarian case-insensitive
                return (Str::contains($nameLower, $queryLower) || Str::contains($statusLower, $queryLower));
            });

            $recordsList = $filteredRecords; // Gunakan data yang sudah difilter
        }

        $totalFiltered = count($recordsList);

        return view('attendance.index', compact('pageTitle', 'totalRecords', 'recordsList', 'searchQuery', 'totalFiltered'));
    }

    // ===================================
    // C R E A T E (Form)
    // ===================================
    public function create()
    {
        $pageTitle = "Catat Kehadiran Mahasiswa Baru"; 
        $statuses = ['Hadir', 'Izin', 'Sakit', 'Alpha'];
        return view('attendance.create', compact('pageTitle', 'statuses'));
    }

    // ===================================
    // C R E A T E (Store Data)
    // ===================================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'date' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        $records = $this->getRecords();
        $newId = empty($records) ? 1 : max(array_keys($records)) + 1;

        $newRecord = [
            'id' => $newId,
            'name' => $request->name,
            'date' => $request->date,
            'status' => $request->status,
        ];

        $records[$newId] = $newRecord;
        $this->setRecords($records);

        return redirect()->route('attendance.index')->with('success', 'Absensi Mahasiswa '.$request->name.' berhasil dicatat!');
    }

    // ===================================
    // R E A D  O N E (Show Detail)
    // ===================================
    public function show($id)
    {
        $records = $this->getRecords();

        if (!isset($records[$id])) {
            abort(404, 'Data absensi tidak ditemukan!');
        }

        $record = $records[$id];
        $pageTitle = "Detail Absensi Mahasiswa: " . $record['name'];

        return view('attendance.show', compact('pageTitle', 'record'));
    }

    // ===================================
    // U P D A T E (Form Edit)
    // ===================================
    public function edit($id)
    {
        $records = $this->getRecords();

        if (!isset($records[$id])) {
            abort(404, 'Data absensi tidak ditemukan!');
        }

        $record = $records[$id];
        $pageTitle = "Edit Absensi Mahasiswa: " . $record['name'];
        $statuses = ['Hadir', 'Izin', 'Sakit', 'Alpha'];

        return view('attendance.edit', compact('pageTitle', 'record', 'statuses'));
    }

    // ===================================
    // U P D A T E (Save Data)
    // ===================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'date' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        $records = $this->getRecords();

        if (!isset($records[$id])) {
            abort(404, 'Data absensi tidak ditemukan!');
        }

        $records[$id]['name'] = $request->name;
        $records[$id]['date'] = $request->date;
        $records[$id]['status'] = $request->status;

        $this->setRecords($records);

        return redirect()->route('attendance.index')->with('success', 'Data absensi Mahasiswa '.$records[$id]['name'].' berhasil diperbarui!');
    }

    // ===================================
    // D E L E T E
    // ===================================
    public function destroy($id)
    {
        $records = $this->getRecords();

        if (!isset($records[$id])) {
            return redirect()->route('attendance.index')->with('error', 'Data absensi tidak ditemukan!');
        }

        $deletedName = $records[$id]['name'];
        unset($records[$id]); // Hapus data dari array

        $this->setRecords($records);

        return redirect()->route('attendance.index')->with('success', 'Data absensi Mahasiswa '.$deletedName.' berhasil dihapus!');
    }
}