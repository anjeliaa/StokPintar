<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StokPintarTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::forceCreate([
            'name' => $role,
            'username' => "uji.$role",
            'email' => "$role@uji.test",
            'password' => bcrypt('rahasia-uji'),
            'role' => $role,
        ]);
    }

    private function gula(): Product
    {
        return Product::create(['name' => 'Gula', 'stock' => 4, 'min_stock' => 5]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_karyawan_tidak_boleh_menambah_barang(): void
    {
        $this->actingAs($this->user('karyawan'))->get('/products/create')->assertForbidden();
    }

    public function test_barang_masuk_menambah_stok(): void
    {
        $gula = $this->gula();

        $this->actingAs($this->user('karyawan'))
            ->post('/movements', ['product_id' => $gula->id, 'type' => 'masuk', 'quantity' => 10])
            ->assertSessionHasNoErrors();

        $this->assertSame(14, (int) $gula->fresh()->stock);
    }

    public function test_stok_tidak_boleh_minus(): void
    {
        $gula = $this->gula();

        $this->actingAs($this->user('karyawan'))
            ->post('/movements', ['product_id' => $gula->id, 'type' => 'keluar', 'quantity' => 100])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(4, (int) $gula->fresh()->stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }
}
