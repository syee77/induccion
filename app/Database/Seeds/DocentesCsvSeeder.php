<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DocentesCsvSeeder extends Seeder
{
    public function run()
    {
        // Ruta al archivo CSV
        $csvFile = __DIR__ . '/data/docentes.csv';

        if (!file_exists($csvFile)) {
            echo "El archivo CSV no existe en: $csvFile\n";
            return;
        }

        
        if (($handle = fopen($csvFile, 'r')) === false) {
            echo "No se pudo abrir el archivo CSV.\n";
            return;
        }

        // Leer la primera fila 
        $header = fgetcsv($handle);

        if ($header === false) {
            echo "El archivo CSV está vacío.\n";
            fclose($handle);
            return;
        }

        $data = [];

        // Recorrer el archivo
        while (($row = fgetcsv($handle)) !== false) {
            
            $record = array_combine($header, $row);

            // Validar que las columnas esperadas existan
            if (!isset($record['cedula'], $record['nombre'], $record['correo'], $record['created_at'], $record['updated_at'])) {
                echo "Fila inválida: " . implode(',', $row) . "\n";
                continue; // saltar esta fila
            }

            // Agregar al arreglo de datos
            $data[] = $record;
        }

        fclose($handle);

        if (empty($data)) {
            echo "No hay datos válidos para insertar.\n";
            return;
        }

        // Insertar todos los registros de una vez
        $this->db->table('docentes')->insertBatch($data);

        echo "Se insertaron " . count($data) . " docentes desde el archivo CSV.\n";
    }
}