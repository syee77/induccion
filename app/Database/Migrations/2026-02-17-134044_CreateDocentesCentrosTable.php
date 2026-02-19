<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDocentesCentrosTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
                'comment'        => 'Identificador interno de la asignación docente-centro',
            ],
            'docente_id'    => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
                'null'       => false,
                'comment'    => 'Docente asignado',
            ],
            'centro_id'     => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
                'null'       => false,
                'comment'    => 'Centro educativo asignado',
            ],
            'rol'           => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'default'    => 'Propiedad',
                'comment'    => 'Rol/tipo de nombramiento (ej. Propiedad, Interino, Recargo)',
            ],
            'fecha_inicio'  => [
                'type'       => 'DATE',
                'null'       => true,
                'comment'    => 'Fecha de inicio de la asignación',
            ],
            'fecha_fin'     => [
                'type'       => 'DATE',
                'null'       => true,
                'comment'    => 'Fecha de fin (si aplica) de la asignación',
            ],
            'activo'        => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
                'null'       => false,
                'default'    => 1,
                'comment'    => 'Estado de la asignación (1 vigente, 0 histórico)',
            ],
            'created_at'    => [
                'type'       => 'DATETIME',
                'null'       => true,
                'comment'    => 'Fecha de creación del registro',
            ],
            'updated_at'    => [
                'type'       => 'DATETIME',
                'null'       => true,
                'comment'    => 'Fecha de última actualización',
            ],
        ]);

        // Llave primaria
        $this->forge->addKey('id', true);

        // Llaves foráneas
        $this->forge->addForeignKey('docente_id', 'docentes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('centro_id', 'centros_educativos', 'id', 'CASCADE', 'CASCADE');

        // Crear la tabla
        $this->forge->createTable('docentes_centros');
    }

    public function down()
    {
        //
        $this->forge->dropTable('docentes_centros');
    }
}
