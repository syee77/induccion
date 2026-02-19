<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDocentesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'cedula' => [
                'type'       => 'VARCHAR',
                'constraint' => 32,
                'null'       => false,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
            ],
            'correo' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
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

        // Índices únicos
        $this->forge->addUniqueKey('cedula');
        $this->forge->addUniqueKey('correo');

        // Crear tabla
        $this->forge->createTable('docentes');
    }

    public function down()
    {
        //
    }
}
