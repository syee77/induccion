<?php

namespace App\Models;

use CodeIgniter\Model;

class DocentesModel extends Model
{
    protected $table            = 'docentes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'cedula',
        'nombre',
        'correo',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Reglas de validación (con unicidad)
    protected $validationRules = [
        'cedula' => 'required|min_length[6]|max_length[32]|is_unique[docentes.cedula,id,{id}]',
        'nombre' => 'required|min_length[3]|max_length[200]',
        'correo' => 'required|valid_email|max_length[200]|is_unique[docentes.correo,id,{id}]',
    ];

    // Mensajes personalizados
    protected $validationMessages = [
        'cedula' => [
            'required'   => 'La cédula es obligatoria.',
            'min_length' => 'La cédula debe tener al menos 6 caracteres.',
            'max_length' => 'La cédula no puede exceder 32 caracteres.',
            'is_unique'  => 'Esta cédula ya está registrada en el sistema.',
        ],
        'nombre' => [
            'required'   => 'El nombre es obligatorio.',
            'min_length' => 'El nombre debe tener al menos 3 caracteres.',
            'max_length' => 'El nombre no puede exceder 200 caracteres.',
        ],
        'correo' => [
            'required'    => 'El correo electrónico es obligatorio.',
            'valid_email' => 'Debe proporcionar un correo electrónico válido.',
            'max_length'  => 'El correo no puede exceder 200 caracteres.',
            'is_unique'   => 'Este correo electrónico ya está registrado.',
        ],
    ];
}