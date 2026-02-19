<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterForeignKeyEstudiantes extends Migration
{
public function up()
    {
        // Eliminar la FK existente (usa el nombre que generó CI4 automáticamente)
        // Por defecto, CI4 nombra las FK como: tabla_columna_foreign
        $this->forge->dropForeignKey('estudiantes', 'estudiantes_centro_id_foreign');
        
        // Volver a crearla con las nuevas reglas: RESTRICT en DELETE, CASCADE en UPDATE
        $this->forge->addForeignKey('centro_id', 'centros_educativos', 'id', 'RESTRICT', 'CASCADE');
    }


    public function down()
    {
        //
    }
}
