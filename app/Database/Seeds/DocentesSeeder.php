<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DocentesSeeder extends Seeder
{
public function run()
    {
        // Datos de ejemplo - 5 docentes con cédula y correo únicos
        $data = [
            [
                'cedula'     => '601800577',
                'nombre'     => 'María de los Ángeles Dimarco García',
                'correo'     => 'maria.dimarco.garcia@mep.go.cr',
                'created_at' => '2026-02-10 08:00:00',
                'updated_at' => '2026-02-10 08:10:00',
            ],
            [
                'cedula'     => '205640891',
                'nombre'     => 'Carlos Alberto Rodríguez Fernández',
                'correo'     => 'carlos.rodriguez@mep.go.cr',
                'created_at' => '2026-01-15 09:30:00',
                'updated_at' => '2026-01-15 09:30:00',
            ],
            [
                'cedula'     => '305120763',
                'nombre'     => 'Ana Lucía Méndez Castro',
                'correo'     => 'ana.mendez@mep.go.cr',
                'created_at' => '2025-11-20 11:45:00',
                'updated_at' => '2025-12-01 10:00:00',
            ],
            [
                'cedula'     => '108920455',
                'nombre'     => 'Jorge Luis Sánchez Ramírez',
                'correo'     => 'jorge.sanchez@mep.go.cr',
                'created_at' => '2026-02-01 14:20:00',
                'updated_at' => '2026-02-01 14:20:00',
            ],
            [
                'cedula'     => '402560389',
                'nombre'     => 'Laura Cristina Jiménez Vargas',
                'correo'     => 'laura.jimenez@mep.go.cr',
                'created_at' => '2025-12-05 07:15:00',
                'updated_at' => '2025-12-10 08:30:00',
            ],
        ];

       
        $this->db->table('docentes')->insertBatch($data);

 
    }
}
