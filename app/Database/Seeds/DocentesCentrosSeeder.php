<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DocentesCentrosSeeder extends Seeder
{
    public function run()
    {
        // Obtener docentes existentes
        $docentes = $this->db->table('docentes')
            ->select('id')
            ->limit(5)
            ->get()
            ->getResultArray();

        if (empty($docentes)) {
            echo "Error: No hay docentes. Ejecuta primero DocentesSeeder.\n";
            return;
        }

        // Obtener centros existentes
        $centros = $this->db->table('centros_educativos')
            ->select('id')
            ->limit(5)
            ->get()
            ->getResultArray();

        if (empty($centros)) {
            echo "Error: No hay centros. Ejecuta primero CentrosEducativosSeeder.\n";
            return;
        }

        // Definir roles posibles
        $roles = ['Propiedad', 'Interino', 'Recargo'];

        // Construir datos de asignaciones
        $data = [
            // 1. Docente 1 asignado a Centro 1 como Propiedad (activo con fecha fin)
            [
                'docente_id'   => $docentes[0]['id'],
                'centro_id'    => $centros[0]['id'],
                'rol'          => 'Propiedad',
                'fecha_inicio' => '2026-02-01',
                'fecha_fin'    => '2026-11-30',
                'activo'       => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            // 2. Docente 1 asignado a Centro 2 como Interino (activo sin fecha fin)
            [
                'docente_id'   => $docentes[0]['id'],
                'centro_id'    => isset($centros[1]) ? $centros[1]['id'] : $centros[0]['id'],
                'rol'          => 'Interino',
                'fecha_inicio' => '2026-03-01',
                'fecha_fin'    => null,
                'activo'       => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            // 3. Docente 2 asignado a Centro 1 como Recargo (histórico)
            [
                'docente_id'   => isset($docentes[1]) ? $docentes[1]['id'] : $docentes[0]['id'],
                'centro_id'    => $centros[0]['id'],
                'rol'          => 'Recargo',
                'fecha_inicio' => '2025-08-15',
                'fecha_fin'    => '2025-12-20',
                'activo'       => 0,
                'created_at'   => '2025-08-15 10:00:00',
                'updated_at'   => '2025-12-20 18:30:00',
            ],
            // 4. Docente 3 asignado a Centro 3 como Propiedad (activo sin fecha fin)
            [
                'docente_id'   => isset($docentes[2]) ? $docentes[2]['id'] : $docentes[0]['id'],
                'centro_id'    => isset($centros[2]) ? $centros[2]['id'] : $centros[0]['id'],
                'rol'          => 'Propiedad',
                'fecha_inicio' => '2025-01-10',
                'fecha_fin'    => null,
                'activo'       => 1,
                'created_at'   => '2025-01-10 09:00:00',
                'updated_at'   => '2025-01-10 09:00:00',
            ],
            // 5. Docente 4 asignado a Centro 4 como Interino (activo con fecha fin futura)
            [
                'docente_id'   => isset($docentes[3]) ? $docentes[3]['id'] : $docentes[0]['id'],
                'centro_id'    => isset($centros[3]) ? $centros[3]['id'] : $centros[0]['id'],
                'rol'          => 'Interino',
                'fecha_inicio' => '2026-02-01',
                'fecha_fin'    => '2026-12-15',
                'activo'       => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        // Insertar datos
        $this->db->table('docentes_centros')->insertBatch($data);

        echo "Asignaciones docente-centro insertadas correctamente.\n";
    }
}