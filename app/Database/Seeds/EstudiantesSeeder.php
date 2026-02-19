<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EstudiantesSeeder extends Seeder
{
    public function run()
    {
        // Obtener centros educativos existentes para asignar estudiantes
        $centros = $this->db->table('centros_educativos')
            ->select('id')
            ->limit(5) // Tomamos hasta 5 centros para variar
            ->get()
            ->getResultArray();

        // Si no hay centros, abortar
        if (empty($centros)) {
            echo "Error: No hay centros educativos. Ejecuta primero CentrosEducativosSeeder.\n";
            return;
        }

        // Datos de ejemplo (5 estudiantes con identificación única)
        $data = [
            [
                'identificacion' => '111870319',
                'nombre'         => 'Ana Pérez Solano',
                'correo'         => 'ana.perez@estudiante.cr',
                'centro_id'      => $centros[0]['id'] ?? 1, // fallback a 1 si no hay suficientes
                'nivel'          => '7°',
                'seccion'        => 'A',
                'created_at'     => '2026-02-10 08:00:00',
                'updated_at'     => '2026-02-10 08:10:00',
            ],
            [
                'identificacion' => '208760542',
                'nombre'         => 'Carlos Méndez Rojas',
                'correo'         => null, // correo opcional
                'centro_id'      => $centros[1]['id'] ?? $centros[0]['id'],
                'nivel'          => '9°',
                'seccion'        => 'B',
                'created_at'     => '2026-01-20 09:15:00',
                'updated_at'     => '2026-01-20 09:15:00',
            ],
            [
                'identificacion' => '315420896',
                'nombre'         => 'María Jiménez Quesada',
                'correo'         => 'maria.jimenez@estudiante.cr',
                'centro_id'      => $centros[2]['id'] ?? $centros[0]['id'],
                'nivel'          => '11°',
                'seccion'        => 'A',
                'created_at'     => '2025-11-05 10:30:00',
                'updated_at'     => '2025-12-01 11:00:00',
            ],
            [
                'identificacion' => '409871236',
                'nombre'         => 'José Luis Fernández Castro',
                'correo'         => 'jose.fernandez@estudiante.cr',
                'centro_id'      => $centros[3]['id'] ?? $centros[0]['id'],
                'nivel'          => '8°',
                'seccion'        => 'C',
                'created_at'     => '2026-02-01 13:45:00',
                'updated_at'     => '2026-02-01 13:45:00',
            ],
            [
                'identificacion' => '512349087',
                'nombre'         => 'Sofía Vargas Morales',
                'correo'         => null,
                'centro_id'      => $centros[4]['id'] ?? $centros[0]['id'],
                'nivel'          => '10°',
                'seccion'        => 'B',
                'created_at'     => '2025-12-10 07:20:00',
                'updated_at'     => '2025-12-15 08:00:00',
            ],
        ];

        // Insertar datos
        $this->db->table('estudiantes')->insertBatch($data);

        echo "Estudiantes insertados correctamente.\n";
    }
}