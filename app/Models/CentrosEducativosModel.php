<?php

namespace App\Models;

use CodeIgniter\Model;

class CentrosEducativosModel extends Model
{
 
protected $table = 'centros_educativos';
 
protected $primaryKey = 'id';
 
protected $useAutoIncrement = true;
 
protected $returnType = 'array';
 
    protected $allowedFields = [
        'codigo_presupuestario',
        'nombre',
        'regional',
        'correo_institucional',
        'telefono',
    ];
 
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
 
    protected $validationRules = [
        'nombre' => 'required|min_length[3]|max_length[200]',
        'codigo_presupuestario' => 'permit_empty|max_length[20]',
        'correo_institucional' => 'permit_empty|valid_email|max_length[200]',
        'telefono' => 'permit_empty|max_length[32]',
        'regional' => 'permit_empty|max_length[120]',
    ];
 
}
