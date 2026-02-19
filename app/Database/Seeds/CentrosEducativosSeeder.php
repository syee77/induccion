<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CentrosEducativosSeeder extends Seeder
{
    public function run()
    {
        // Datos de ejemplo respetando la estructura y unicidad del código presupuestario
        $data = [
            [
                'codigo_presupuestario' => '4116',
                'nombre'                 => 'Liceo de Pérez Zeledón',
                'regional'               => 'Dirección Regional Pérez Zeledón',
                'correo_institucional'   => 'liceo.perez@mep.go.cr',
                'telefono'               => '2771-1234',
                'created_at'             => date('Y-m-d H:i:s'),
                'updated_at'             => date('Y-m-d H:i:s'),
            ],
            [
                'codigo_presupuestario' => '4125',
                'nombre'                 => 'Escuela La Central',
                'regional'               => 'Dirección Regional Pérez Zeledón',
                'correo_institucional'   => 'central.perez@mep.go.cr',
                'telefono'               => '2771-5678',
                'created_at'             => date('Y-m-d H:i:s'),
                'updated_at'             => date('Y-m-d H:i:s'),
            ],
            [
                'codigo_presupuestario' => '4203',
                'nombre'                 => 'CTP de San Isidro',
                'regional'               => 'Dirección Regional Pérez Zeledón',
                'correo_institucional'   => 'ctp.sanisidro@mep.go.cr',
                'telefono'               => '2772-3344',
                'created_at'             => date('Y-m-d H:i:s'),
                'updated_at'             => date('Y-m-d H:i:s'),
            ],
            // Centro sin código presupuestario (nulo)
            [
                'codigo_presupuestario' => null,
                'nombre'                 => 'Centro Educativo Privado Monteverde',
                'regional'               => 'Dirección Regional Puntarenas',
                'correo_institucional'   => 'info@monteverde.ed.cr',
                'telefono'               => '2645-7788',
                'created_at'             => date('Y-m-d H:i:s'),
                'updated_at'             => date('Y-m-d H:i:s'),
            ],
        ];

        
        $this->db->table('centros_educativos')->insertBatch($data);

      
    }
}
