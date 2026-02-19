<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Estudiantes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
                'comment'        => 'Identificador interno del estudiante',
            ],
            'identificacion' => [
                'type'       => 'VARCHAR',
                'constraint' => 32,
                'null'       => false,
                'comment'    => 'Identificación del estudiante',
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
                'comment'    => 'Nombre completo del estudiante',
            ],
            'correo' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
                'comment'    => 'Correo del estudiante (opcional)',
            ],
            'centro_id' => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
                'null'       => false,
                'comment'    => 'Centro educativo al que pertenece el estudiante',
            ],
            'nivel' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'comment'    => 'Nivel/grado (si aplica)',
            ],
            'seccion' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'comment'    => 'Sección (si aplica)',
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'comment' => 'Fecha de creación del registro',
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'comment' => 'Fecha de última actualización',
            ],
        ]);

        // llave primaria
        $this->forge->addKey('id', true);

        // llave única para 'identificacion'
        $this->forge->addUniqueKey('identificacion');

        // llave foránea (tabla 'CentrosEducativos')
        $this->forge->addForeignKey('centro_id', 'centros_educativos', 'id', 'RESTRICT', 'CASCADE');

        // Crear la tabla
        $this->forge->createTable('estudiantes');
    }

    public function down()
    {
        //
    }
}
