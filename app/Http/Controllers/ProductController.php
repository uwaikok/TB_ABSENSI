<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; // Pastikan ini ada

class ProductController extends Controller
{
    // Data inisial
    protected $initialProducts = [
        1 => ['id' => 1, 'name' => 'Laptop Gaming', 'price' => 12000000, 'stock' => 5],
        2 => ['id' => 2, 'name' => 'Smartphone ', 'price' => 5500000, 'stock' => 12],
        3 => ['id' => 3, 'name' => 'Mouse Gaming ', 'price' => 450000, 'stock' => 30],
    ];

    /**
     * Memuat data produk, baik dari Session atau data inisial.
     */
    protected function getProducts()
    {
        // Ambil data 'products' dari session. Jika tidak ada, gunakan data inisial.
        $products = Session::get('products', $this->initialProducts);
        return $products;
    }

    /**
     * READ ALL: Menampilkan daftar semua produk.
     */
    public function index()
    {
        $productsList = $this->getProducts();
        $pageTitle = "Daftar Produk Unggulan";
        $totalProducts = count($productsList);

        return view('products.index', compact('pageTitle', 'totalProducts', 'productsList'));
    }

    /**
     * 🟢 METODE YANG HILANG/BELUM DITAMBAHKAN 🟢
     * CREATE: Menampilkan formulir untuk membuat produk baru.
     */
    public function create()
    {
        $pageTitle = "Buat Produk Baru";
        // Pastikan view ini ada: resources/views/products/create.blade.php
        return view('products.create', compact('pageTitle')); 
    }

    /**
     * CREATE: Menyimpan data produk baru ke Session.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $products = $this->getProducts();

        $newId = empty($products) ? 1 : max(array_keys($products)) + 1;

        $newProduct = [
            'id' => $newId,
            'name' => $request->name,
            'price' => (int) $request->price,
            'stock' => (int) $request->stock,
        ];

        $products[$newId] = $newProduct;
        Session::put('products', $products);

        return redirect()->route('products.index')->with('success', 'Produk **'.$request->name.'** berhasil ditambahkan dan disimpan ke Session!');
    }

    /**
     * READ ONE: Menampilkan detail produk spesifik.
     */
    public function show($id)
    {
        $products = $this->getProducts();

        if (!isset($products[$id])) {
            abort(404, 'Produk tidak ditemukan!');
        }

        $product = $products[$id];
        $pageTitle = "Detail Produk: " . $product['name'];

        return view('products.show', compact('pageTitle', 'product'));
    }
}