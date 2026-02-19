<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DocentesModel;

class Docentes extends BaseController
{
    /**
     * Obtiene todos los docentes ordenados por nombre ascendente
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $model = new DocentesModel();
        $docentes = $model->orderBy('nombre', 'ASC')->findAll();

        return $this->response->setJSON([
            'ok'    => true,
            'total' => count($docentes),
            'data'  => $docentes,
        ]);
    }

    /**
     * Busca un docente por su número de cédula
     *
     * @param string|null $cedula Número de cédula a buscar
     * @return ResponseInterface
     */
    public function buscarPorCedula($cedula = null)
    {
        if ($cedula === null) {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'Debe proporcionar un número de cédula'
            ]);
        }

        $model = new DocentesModel();
        $docente = $model->where('cedula', $cedula)->first();

        if ($docente) {
            return $this->response->setJSON([
                'ok'    => true,
                'total' => 1,
                'data'  => $docente
            ]);
        } else {
            return $this->response->setJSON([
                'ok'      => false,
                'total'   => 0,
                'data'    => null,
                'mensaje' => 'No se encontró un docente con la cédula ' . $cedula
            ]);
        }
    }

    /**
     * Crea un nuevo docente
     *
     * @return ResponseInterface
     */
    public function crear()
    {
        $data = $this->request->getJSON(true);
        if (!$data) {
            $data = $this->request->getPost();
        }

        if (empty($data)) {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'No se recibieron datos para crear el docente'
            ]);
        }

        $model = new DocentesModel();

        if ($model->save($data)) {
            $nuevoId = $model->getInsertID();
            $nuevoDocente = $model->find($nuevoId);

            return $this->response->setJSON([
                'ok'      => true,
                'mensaje' => 'Docente creado exitosamente',
                'id'      => $nuevoId,
                'data'    => $nuevoDocente
            ]);
        } else {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'Error al crear el docente',
                'errores' => $model->errors()
            ]);
        }
    }

    // Método para actualizar 
    public function actualizar($cedula = null)
    {
        if ($cedula === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'      => false,
                'mensaje' => 'Debe proporcionar un número de cédula'
            ]);
        }

        $model = new DocentesModel();

        // Buscar el docente por cédula para obtener su ID
        $docenteExistente = $model->where('cedula', $cedula)->first();
        if (!$docenteExistente) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'      => false,
                'mensaje' => 'No se encontró un docente con la cédula ' . $cedula
            ]);
        }

        $id = $docenteExistente['id'];

        // Obtener datos de la petición
        $data = $this->request->getJSON(true);
        if (!$data) {
            $data = $this->request->getRawInput(); // para PUT con form-data
        }

        if (empty($data)) {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'No se recibieron datos para actualizar'
            ]);
        }


        if ($model->update($id, $data)) {
            $docenteActualizado = $model->find($id);
            return $this->response->setJSON([
                'ok'      => true,
                'mensaje' => 'Docente actualizado correctamente',
                'data'    => $docenteActualizado
            ]);
        } else {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'      => false,
                'mensaje' => 'Error al actualizar el docente',
                'errores' => $model->errors()
            ]);
        }
    }

}