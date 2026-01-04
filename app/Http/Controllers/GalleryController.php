<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; 

class GalleryController extends Controller
{
    // Data inisial (Simulasi awal foto di galeri)
    protected $initialPhotos = [
        1 => ['id' => 1, 'title' => 'Gedung Aula Mussadad', 'photographer' => 'Budi', 'year' => 2025],
        2 => ['id' => 2, 'title' => 'Acara Wisuda', 'photographer' => 'Santi', 'year' => 2025],
    ];

    /**
     * Memuat data foto dari Session atau data inisial.
     */
    protected function getPhotos()
    {
        // Ambil data 'photos' dari session. Jika tidak ada, gunakan data inisial.
        $photos = Session::get('photos', $this->initialPhotos);
        return $photos;
    }

    /**
     * READ ALL: Menampilkan daftar semua foto.
     */
    public function index()
    {
        $photosList = $this->getPhotos();
        $galleryTitle = "Daftar Foto Galeri Kampus";
        $imageCount = count($photosList);

        return view('gallery.index', compact('galleryTitle', 'imageCount', 'photosList'));
    }

    /**
     * CREATE: Menampilkan formulir untuk membuat foto baru.
     */
    public function create()
    {
        $galleryTitle = "Upload Foto Baru";
        return view('gallery.create', compact('galleryTitle'));
    }

    /**
     * CREATE: Menyimpan data foto baru ke Session.
     */
    public function store(Request $request)
    {
        // Validasi Input
        $request->validate([
            'title' => 'required|string|max:100',
            'photographer' => 'required|string|max:50',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $photos = $this->getPhotos();

        // Tentukan ID baru
        $newId = empty($photos) ? 1 : max(array_keys($photos)) + 1;

        // Buat data foto baru
        $newPhoto = [
            'id' => $newId,
            'title' => $request->title,
            'photographer' => $request->photographer,
            'year' => (int) $request->year,
        ];

        // Tambahkan foto baru dan simpan ke Session
        $photos[$newId] = $newPhoto;
        Session::put('photos', $photos);

        return redirect()->route('gallery.index')->with('success', 'Foto **'.$request->title.'** berhasil di-upload ke galeri!');
    }

    /**
     * READ ONE: Menampilkan detail foto spesifik.
     */
    public function show($id)
    {
        $photos = $this->getPhotos();

        // Cari foto berdasarkan ID
        if (!isset($photos[$id])) {
            abort(404, 'Foto tidak ditemukan!');
        }

        $photo = $photos[$id];
        $galleryTitle = "Detail Foto: " . $photo['title'];

        return view('gallery.show', compact('galleryTitle', 'photo'));
    }
}