<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductosPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $vendedor = User::where('rol', 'vendedor')->first();

        if (!$vendedor) {
            return;
        }

        $productos = [
            [
                'nombre' => 'Collar artesanal de semillas amazónicas',
                'categoria' => 'Joyería',
                'precio' => 35.00,
                'stock' => 12,
                'descripcion' => 'Collar tejido a mano con semillas naturales de la selva peruana.',
                'user_id' => $vendedor->id,
            ],
            [
                'nombre' => 'Bolso tejido en telar de cintura',
                'categoria' => 'Textiles',
                'precio' => 85.00,
                'stock' => 5,
                'descripcion' => 'Bolso artesanal elaborado con algodón nativo teñido naturalmente.',
                'user_id' => $vendedor->id,
            ],
            [
                'nombre' => 'Jarrón de cerámica tradicional',
                'categoria' => 'Cerámica',
                'precio' => 60.00,
                'stock' => 8,
                'descripcion' => 'Cerámica moldeada y pintada a mano con diseños ancestrales.',
                'user_id' => $vendedor->id,
            ],
        ];

        foreach ($productos as $item) {
            Producto::firstOrCreate(
                ['nombre' => $item['nombre']],
                $item
            );
        }
    }
}
