<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EstudiantesModel;
use App\Models\CentrosEducativosModel; // Importamos el modelo de centros

class Estudiantes extends BaseController
{
    /**
     * Obtiene todos los estudiantes ordenados por nombre ascendente
     */
    public function index()
    {
        $model = new EstudiantesModel();
        $estudiantes = $model->orderBy('nombre', 'ASC')->findAll();

        return $this->response->setJSON([
            'ok'    => true,
            'total' => count($estudiantes),
            'data'  => $estudiantes,
        ]);
    }

    /**
     * Busca un estudiante por su número de identificación
     */
    public function buscarPorIdentificacion($identificacion = null)
    {
        if ($identificacion === null) {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'Debe proporcionar un número de identificación'
            ]);
        }

        $model = new EstudiantesModel();
        $estudiante = $model->where('identificacion', $identificacion)->first();

        if ($estudiante) {
            return $this->response->setJSON([
                'ok'    => true,
                'total' => 1,
                'data'  => $estudiante
            ]);
        } else {
            return $this->response->setJSON([
                'ok'      => false,
                'total'   => 0,
                'data'    => null,
                'mensaje' => 'No se encontró un estudiante con la identificación ' . $identificacion
            ]);
        }
    }

    public function crear()
    {
        // Obtener los datos de la petición JSON
        $data = $this->request->getJSON(true);
        if (!$data) {
            $data = $this->request->getPost();
        }

        // Verificar que se enviaron datos
        if (empty($data)) {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'No se recibieron datos para crear el estudiante'
            ]);
        }

        // --- Validación por código presupuestario del centro ---
        // Verificamos que se haya enviado el campo 'centro_codigo'
        if (!isset($data['centro_codigo']) || empty($data['centro_codigo'])) {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'Debe proporcionar el código presupuestario del centro educativo'
            ]);
        }

        $centroModel = new CentrosEducativosModel();
        // Buscamos el centro por su código presupuestario (campo: 'codigo_presupuestario')
        $centro = $centroModel->where('codigo_presupuestario', $data['centro_codigo'])->first();

        if (!$centro) {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'El centro educativo con código ' . $data['centro_codigo'] . ' no existe'
            ]);
        }

        // Asignamos el ID del centro encontrado al campo 'centro_id' que espera el modelo de estudiantes
        $data['centro_id'] = $centro['id'];

        // Eliminamos el campo auxiliar 'centro_codigo' para no enviarlo al modelo
        unset($data['centro_codigo']);

        // Intentar guardar usando el modelo de estudiantes (aplica validaciones automáticas)
        $estudianteModel = new EstudiantesModel();
        if ($estudianteModel->save($data)) {
            $nuevoId = $estudianteModel->getInsertID();
            $nuevoEstudiante = $estudianteModel->find($nuevoId);

            return $this->response->setJSON([
                'ok'      => true,
                'mensaje' => 'Estudiante creado exitosamente',
                'id'      => $nuevoId,
                'data'    => $nuevoEstudiante
            ]);
        } else {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'Error al crear el estudiante',
                'errores' => $estudianteModel->errors()
            ]);
        }
    }

    /**
     * Elimina un estudiante por su ID (borrado físico)
     * DELETE /estudiantes/(:num)
     */
    public function eliminar($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'      => false,
                'mensaje' => 'Debe proporcionar un ID válido de estudiante'
            ]);
        }

        $model = new EstudiantesModel();

        // Verificar si el estudiante existe
        $estudiante = $model->find($id);
        if (!$estudiante) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'      => false,
                'mensaje' => 'No se encontró un estudiante con el ID ' . $id
            ]);
        }

        // Intentar eliminar
        if (!$model->delete($id)) {
            return $this->response->setStatusCode(500)->setJSON([
                'ok'      => false,
                'mensaje' => 'No se pudo eliminar el estudiante',
                'errores' => $model->errors() // opcional
            ]);
        }

        return $this->response->setJSON([
            'ok'      => true,
            'mensaje' => 'Estudiante eliminado definitivamente',
            'id'      => (int) $id
        ]);
    }

    // Actualizar estudiante

    public function actualizar($identificacion = null)
    {
        if ($identificacion === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'      => false,
                'mensaje' => 'Debe proporcionar la identificación del estudiante'
            ]);
        }

        // Obtener los datos de la petición (JSON o POST)
        $data = $this->request->getJSON(true);
        if (!$data) {
            $data = $this->request->getRawInput(); // Para PUT en form-data
        }

        if (empty($data)) {
            return $this->response->setJSON([
                'ok'      => false,
                'mensaje' => 'No se recibieron datos para actualizar'
            ]);
        }

        $model = new EstudiantesModel();

        // Buscar el estudiante por cedula
        $estudiante = $model->where('identificacion', $identificacion)->first();
        if (!$estudiante) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'      => false,
                'mensaje' => 'No se encontró un estudiante con la identificación ' . $identificacion
            ]);
        }

        // Si se envía un nuevo código de centro (centro_codigo), procesarlo
        if (isset($data['centro_codigo'])) {
            $centroModel = new CentrosEducativosModel();
            $centro = $centroModel->where('codigo_presupuestario', $data['centro_codigo'])->first();
            if (!$centro) {
                return $this->response->setJSON([
                    'ok'      => false,
                    'mensaje' => 'El centro educativo con código ' . $data['centro_codigo'] . ' no existe'
                ]);
            }
            $data['centro_id'] = $centro['id'];
            unset($data['centro_codigo']);
        }

        // Si se envía una nueva identificación, validar que no exista ya (excepto para el mismo estudiante)
        if (isset($data['identificacion']) && $data['identificacion'] !== $estudiante['identificacion']) {
            // Verificar si la nueva identificación ya está en uso por otro estudiante
            $existe = $model->where('identificacion', $data['identificacion'])->first();
            if ($existe && $existe['id'] != $estudiante['id']) {
                return $this->response->setJSON([
                    'ok'      => false,
                    'mensaje' => 'La identificación ya está registrada por otro estudiante'
                ]);
            }
        }

        // Actualizar solo los campos enviados
        if ($model->update($estudiante['id'], $data)) {
            $estudianteActualizado = $model->find($estudiante['id']);
            return $this->response->setJSON([
                'ok'      => true,
                'mensaje' => 'Estudiante actualizado exitosamente',
                'data'    => $estudianteActualizado
            ]);
        } else {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'      => false,
                'mensaje' => 'Error al actualizar el estudiante',
                'errores' => $model->errors()
            ]);
        }
    }

}
