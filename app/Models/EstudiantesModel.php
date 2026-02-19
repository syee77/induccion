<?php

namespace App\Models;

use CodeIgniter\Model;

class EstudiantesModel extends Model
{
    // Nombre de la tabla
    protected $table = 'estudiantes';

    // Clave primaria
    protected $primaryKey = 'id';

    // Tipo de clave primaria (autoincrement)
    protected $useAutoIncrement = true;

    // Tipo de dato que devuelven las consultas (array, object, o entidad)
    protected $returnType = 'array';

    // Si se usa Soft Deletes
    protected $useSoftDeletes = false;

    // Habilitar timestamps automáticos
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Formato de fecha
    protected $dateFormat = 'datetime';

    // Campos permitidos para asignación masiva (importante: todos excepto id y fechas automáticas)
    protected $allowedFields = [
        'identificacion',
        'nombre',
        'correo',
        'centro_id',
        'nivel',
        'seccion',
        // 'created_at' y 'updated_at' se manejan automáticamente, no es necesario incluirlos
    ];

    // Reglas de validación
    protected $validationRules = [
        'identificacion' => 'required|max_length[32]|is_unique[estudiantes.identificacion,id,{id}]',
        'nombre'         => 'required|max_length[200]',
        'correo'         => 'permit_empty|valid_email|max_length[200]',
        'centro_id'      => 'required|integer',
        'nivel'          => 'permit_empty|max_length[50]',
        'seccion'        => 'permit_empty|max_length[50]',
    ];

    // Mensajes personalizados de validación
    protected $validationMessages = [
        'identificacion' => [
            'required'   => 'La identificación es obligatoria.',
            'max_length' => 'La identificación no puede exceder 32 caracteres.',
            'is_unique'  => 'Esta identificación ya está registrada.',
        ],
        'nombre' => [
            'required'   => 'El nombre es obligatorio.',
            'max_length' => 'El nombre no puede exceder 200 caracteres.',
        ],
        'correo' => [
            'valid_email' => 'Debe proporcionar un correo electrónico válido.',
            'max_length'  => 'El correo no puede exceder 200 caracteres.',
        ],
        'centro_id' => [
            'required' => 'El centro educativo es obligatorio.',
            'integer'  => 'El centro educativo debe ser un ID válido.',
        ],
    ];

    // Opcional: relaciones con otros modelos
    public function centro()
    {
        return $this->belongsTo('App\Models\CentroModel', 'centro_id', 'id');
    }
}