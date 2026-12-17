<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MovementController extends Controller
{
    public function index()
    {
        return view('laporan', ['movements' => StockMovement::with('product', 'user')->latest()->latest('id')->limit(100)->get()]);
    }

    public function create()
    {
        return view('movement', ['movement' => null, 'products' => Product::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:masuk,keluar',
            'quantity' => 'required|integer|min:1|max:100000',
            'note' => 'nullable|string|max:200',
        ]);

        DB::transaction(function () use ($data, $request) {
            $this->adjust($data['product_id'], $this->sign($data['type']) * $data['quantity']);
            StockMovement::create($data + ['user_id' => $request->user()->id]);
        });

        $p = \App\Models\Product::find($data['product_id']);
$jumlah = $data['quantity'];
$pesan = $data['type'] === 'masuk'
    ? "Barang masuk: {$p->name} +{$jumlah}. Stok sekarang {$p->stock}."
    : "Barang keluar: {$p->name} −{$jumlah}. Sisa stok {$p->stock}.";
if ($data['type'] === 'keluar' && $p->stock <= $p->min_stock) {
    $pesan .= ' Stok sudah di batas minimum, perlu belanja.';
}

return redirect()->route('dashboard')->with('ok', $pesan);
    }

    public function edit(StockMovement $movement)
    {
        return view('movement', compact('movement'));
    }

    public function update(Request $request, StockMovement $movement)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:100000',
            'note' => 'nullable|string|max:200',
        ]);

        DB::transaction(function () use ($data, $movement) {
            $this->adjust($movement->product_id, $this->sign($movement->type) * ($data['quantity'] - $movement->quantity));
            $movement->update($data);
        });

        return redirect()->route('laporan')->with('ok', 'Catatan diperbarui.');
    }

    public function destroy(StockMovement $movement)
    {
        DB::transaction(function () use ($movement) {
            $this->adjust($movement->product_id, -$this->sign($movement->type) * $movement->quantity);
            $movement->delete();
        });

        return redirect()->route('laporan')->with('ok', 'Catatan dihapus, stok disesuaikan.');
    }

    private function sign(string $type): int
    {
        return $type === 'masuk' ? 1 : -1;
    }

    // Kunci baris barang agar stok tidak bisa minus walau dicatat bersamaan.
    private function adjust(int $productId, int $delta): void
    {
        $product = Product::lockForUpdate()->findOrFail($productId);

        if ($product->stock + $delta < 0) {
            throw ValidationException::withMessages(['quantity' => "Stok tidak cukup. Sisa: {$product->stock}."]);
        }
        $product->increment('stock', $delta);
    }
}
