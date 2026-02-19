<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCentrosEducativos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'codigo_presupuestario' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
            ],
            'regional' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ],
            'correo_institucional' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
            ],
            'telefono' => [
                'type'       => 'VARCHAR',
                'constraint' => 32,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        // Llave primaria
        $this->forge->addKey('id', true);

        // Índice único para código presupuestario (si aplica)
        // Nota: se permite NULL, pero los valores no nulos deben ser únicos
        $this->forge->addUniqueKey('codigo_presupuestario','uq_codigo_presupuestario');

        // Crear tabla
        $this->forge->createTable('centros_educativos');
    }

    public function down()
    {
        $this->forge->dropTable('centros_educativos');
        //
    }
}
