<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Importante para usar DB::table

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insertamos datos de prueba
        DB::table('productos')->insert([
            [
                'nombre' => 'Laptop Gamer',
                'descripcion' => 'Una laptop potente para juegos de última generación.',
                'precio' => 15000.00,
                'stock' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Mouse Inalámbrico',
                'descripcion' => 'Mouse ergonómico con conexión Bluetooth.',
                'precio' => 450.50,
                'stock' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Teclado Mecánico',
                'descripcion' => 'Teclado RGB con switches azules.',
                'precio' => 1200.00,
                'stock' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Monitor 4K',
                'descripcion' => 'Monitor de 27 pulgadas con resolución UHD.',
                'precio' => 8500.99,
                'stock' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
