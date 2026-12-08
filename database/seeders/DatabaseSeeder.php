<?php

namespace Database\Seeders;

use App\Models\Billete;
use App\Models\Pastor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Primer usuario: el pastor entra con admin / admin
        Pastor::create([
            'nombre' => 'admin',
            'apellido' => 'admin',
            'contrasena' => Hash::make('admin'),
        ]);

        // Billetes en lempiras
        foreach ([10, 20, 50, 100, 500] as $valor) {
            Billete::create([
                'nombre' => 'L ' . $valor,
                'valor' => $valor,
            ]);
        }
    }
}
