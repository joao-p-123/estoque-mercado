<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $beverages = Category::query()->updateOrCreate(['name' => 'Bebidas'], [
            'name' => 'Bebidas',
            'description' => 'Refrigerantes, aguas, sucos e similares.',
        ]);

        $bakery = Category::query()->updateOrCreate(['name' => 'Padaria'], [
            'name' => 'Padaria',
            'description' => 'Paes, bolos e produtos frescos.',
        ]);

        $supplierA = Supplier::query()->updateOrCreate(['document' => '12.345.678/0001-99'], [
            'name' => 'Distribuidora Central',
            'document' => '12.345.678/0001-99',
            'email' => 'contato@central.com',
            'phone' => '(11) 4000-1234',
            'contact_name' => 'Maria Silva',
            'address' => 'Rua das Flores, 100',
        ]);

        $supplierB = Supplier::query()->updateOrCreate(['document' => '98.765.432/0001-10'], [
            'name' => 'Padaria Bom Sabor',
            'document' => '98.765.432/0001-10',
            'email' => 'vendas@bomsabor.com',
            'phone' => '(11) 4111-8899',
            'contact_name' => 'Carlos Souza',
            'address' => 'Av. Mercado, 456',
        ]);

        Product::query()->updateOrCreate(['sku' => 'REF-001'], [
            'name' => 'Refrigerante Cola 2L',
            'sku' => 'REF-001',
            'barcode' => '7891000100011',
            'description' => 'Garrafa pet de 2 litros.',
            'category_id' => $beverages->id,
            'supplier_id' => $supplierA->id,
            'purchase_price' => 5.80,
            'sale_price' => 8.99,
            'stock' => 48,
            'minimum_stock' => 12,
            'unit' => 'un',
            'status' => true,
        ]);

        Product::query()->updateOrCreate(['sku' => 'PAD-001'], [
            'name' => 'Pao Frances',
            'sku' => 'PAD-001',
            'barcode' => '7891000100028',
            'description' => 'Venda por unidade.',
            'category_id' => $bakery->id,
            'supplier_id' => $supplierB->id,
            'purchase_price' => 0.35,
            'sale_price' => 0.79,
            'stock' => 150,
            'minimum_stock' => 40,
            'unit' => 'un',
            'status' => true,
        ]);
    }
}
