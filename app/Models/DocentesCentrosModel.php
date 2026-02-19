<?php

namespace App\Models;

use CodeIgniter\Model;

class DocentesCentrosModel extends Model
{
    // Nombre de la tabla
    protected $table = 'docentes_centros';

    // Llave primaria
    protected $primaryKey = 'id';

    // Tipo de llave primaria (autoincremental)
    protected $useAutoIncrement = true;

    // Tipo de dato que devuelven las consultas 
    protected $returnType = 'array';

    protected $useSoftDeletes = false;

    // Habilitar timestamps automáticos
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Formato de fecha
    protected $dateFormat = 'datetime';

    // Campos permitidos para asignación masiva
    protected $allowedFields = [
        'docente_id',
        'centro_id',
        'rol',
        'fecha_inicio',
        'fecha_fin',
        'activo',
        // created_at y updated_at se manejan automáticamente
    ];

    // Reglas de validación
    protected $validationRules = [
        'docente_id'   => 'required|integer|is_not_unique[docentes.id]',
        'centro_id'    => 'required|integer|is_not_unique[centros_educativos.id]',
        'rol'          => 'permit_empty|max_length[50]',
        'fecha_inicio' => 'permit_empty|valid_date[Y-m-d]',
        'fecha_fin'    => 'permit_empty|valid_date[Y-m-d]',
        'activo'       => 'permit_empty|in_list[0,1]',  // O boolean
    ];

    // Mensajes personalizados de validación
    protected $validationMessages = [
        'docente_id' => [
            'required'       => 'El docente es obligatorio.',
            'integer'        => 'El ID del docente debe ser un número entero.',
            'is_not_unique'  => 'El docente especificado no existe.',
        ],
        'centro_id' => [
            'required'       => 'El centro educativo es obligatorio.',
            'integer'        => 'El ID del centro debe ser un número entero.',
            'is_not_unique'  => 'El centro educativo especificado no existe.',
        ],
        'rol' => [
            'max_length' => 'El rol no puede exceder 50 caracteres.',
        ],
        'fecha_inicio' => [
            'valid_date' => 'La fecha de inicio debe tener formato YYYY-MM-DD.',
        ],
        'fecha_fin' => [
            'valid_date' => 'La fecha de fin debe tener formato YYYY-MM-DD.',
        ],
        'activo' => [
            'in_list' => 'El campo activo debe ser 0 o 1.',
        ],
    ];

    public function getDocentesByCentro(int $centroId): array
    {
        return $this->select('
                docentes.id,
                docentes.cedula,
                docentes.nombre,
                docentes.correo,
                docentes_centros.rol,
                docentes_centros.fecha_inicio,
                docentes_centros.fecha_fin,
                docentes_centros.activo
            ')
            ->join('docentes', 'docentes.id = docentes_centros.docente_id')
            ->where('docentes_centros.centro_id', $centroId)
            ->where('docentes_centros.activo', 1)
            ->orderBy('docentes.nombre', 'ASC')
            ->findAll();
    }
}
