<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Rata-rata keluar dihitung dari 7 hari penuh sebelum hari ini.
        $products = Product::withSum(['movements as keluar' => fn ($q) => $q
            ->where('type', 'keluar')
            ->where('created_at', '>=', today()->subDays(7))
            ->where('created_at', '<', today())], 'quantity')
            ->orderBy('name')->get();

        foreach ($products as $p) {
            $avg = ($p->keluar ?? 0) / 7;
            $p->days_left = $avg > 0 ? (int) floor($p->stock / $avg) : null;
            $p->low = $p->stock <= $p->min_stock || ($p->days_left !== null && $p->days_left <= 3);
            // Segera habis: stok masih di atas minimum, tetapi habis dalam 3 hari atau kurang
            $p->soon = $p->low && $p->stock > $p->min_stock;
            // Target: stok minimum + kebutuhan 7 hari ke depan
            $p->buy = $p->low ? max(1, $p->min_stock + (int) ceil($avg * 7) - $p->stock) : 0;
        }

        $shopping = $products->where('buy', '>', 0);
        $text = "Daftar belanja:\n".$shopping->map(fn ($p) => "- {$p->name}: {$p->buy}")->implode("\n");

        return view('dashboard', compact('products', 'shopping', 'text'));
    }

    public function create()
    {
        return view('product', ['product' => new Product]);
    }

    public function store(Request $request)
    {
        Product::create($this->validated($request));

        return redirect()->route('dashboard')->with('ok', 'Barang ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('product', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('dashboard')->with('ok', 'Barang diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->movements()->exists()) {
            return back()->withErrors('Barang yang punya riwayat stok tidak bisa dihapus.');
        }
        $product->delete();

        return redirect()->route('dashboard')->with('ok', 'Barang dihapus.');
    }

    // Stok sengaja tidak bisa diisi di sini: hanya berubah lewat catatan stok.
    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:100|unique:products,name,'.$product?->id,
            'min_stock' => 'required|integer|min:0|max:100000',
        ]);
    }
}