<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\CentrosEducativosModel;
use App\Models\DocentesCentrosModel;
use CodeIgniter\Database\Exceptions\DatabaseException; // <-- IMPORTANTE

class CentrosEducativos extends BaseController
{
    public function store()
    {
        $model = new CentrosEducativosModel();
        $data = $this->request->getJSON(true) ?? [];

        // Validar con las reglas del modelo (unifica todo)
        if (!$model->validate($data)) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'     => false,
                'message' => 'Datos inválidos.',
                'errors'  => $model->errors(),
            ]);
        }

        try {
            $id = $model->insert($data);
            
            // Verificar si la inserción fue exitosa
            if ($id === false) {
                return $this->response->setStatusCode(500)->setJSON([
                    'ok'     => false,
                    'message' => 'Error al insertar el centro educativo.',
                    'errors'  => $model->errors()
                ]);
            }

            return $this->response->setJSON([
                'ok'      => true,
                'message' => 'Centro educativo creado exitosamente.',
                'id'      => (int) $id,
                'data'    => $model->find($id),
            ]);

        } catch (DatabaseException $e) {
            // Registrar el error y devolver mensaje genérico
            log_message('error', '[DatabaseException] ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'ok'      => false,
                'message' => 'Error interno al crear el centro educativo.'
            ]);
        }
    }

public function docentesPorCentro(int $id)
    {
        $model = new DocentesCentrosModel();
 
        // 1️ Obtener docentes
        $docentes = $model->getDocentesByCentro($id);
 
        // 2️ Validar si el centro existe (opcional pero profesional)
        if (empty($docentes)) {
            return $this->response->setJSON([
                'ok' => true,
                'total' => 0,
                'data' => [],
                'message' => 'No hay docentes asignados o el centro no existe.'
            ]);
        }
 
        // 3️ Respuesta estándar
        return $this->response->setJSON([
            'ok'    => true,
            'total' => count($docentes),
            'data'  => $docentes,
        ]);
    }

}