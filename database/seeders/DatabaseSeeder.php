<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

// Semua data di sini sintetis (buatan), bukan data warung asli.
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_PASSWORD') ?: throw new \RuntimeException('Isi SEED_PASSWORD di file .env');

        $users = [];
        $accounts = ['anjelia' => 'pemilik', 'nurul' => 'karyawan', 'aggra' => 'karyawan'];

        foreach ($accounts as $name => $role) {
            $users[$role] = User::forceCreate([
                'name' => ucfirst($name),
                'username' => "$name.$role",
                'email' => "$name@warung.test",
                'password' => bcrypt($password),
                'role' => $role,
            ]);
        }

        // nama, stok sekarang, stok minimum, keluar per hari
        $items = [
            ['Beras 1 kg', 20, 5, 3],
            ['Gula 1 kg', 4, 5, 2],
            ['Minyak goreng 1 L', 6, 6, 2],
            ['Mi instan', 40, 10, 8],
            ['Kopi sachet', 8, 10, 5],
            ['Teh celup', 15, 5, 1],
            ['Telur (butir)', 30, 20, 10],
            ['Sabun mandi', 12, 4, 1],
        ];

        foreach ($items as [$name, $stock, $min, $daily]) {
            $product = Product::create(['name' => $name, 'stock' => $stock, 'min_stock' => $min]);

            // stok awal = stok sekarang + semua barang keluar selama 7 hari
            $this->record($product, $users['pemilik'], 'masuk', $stock + $daily * 7, 8);

            for ($day = 7; $day >= 1; $day--) {
                $this->record($product, $users['karyawan'], 'keluar', $daily, $day);
            }
        }
    }

    private function record(Product $product, User $user, string $type, int $qty, int $daysAgo): void
    {
        StockMovement::forceCreate([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'type' => $type,
            'quantity' => $qty,
            'note' => 'data demo',
            'created_at' => now()->subDays($daysAgo),
            'updated_at' => now()->subDays($daysAgo),
        ]);
    }
}
