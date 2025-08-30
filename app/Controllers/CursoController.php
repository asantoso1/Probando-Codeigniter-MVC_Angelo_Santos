<?php

namespace App\Controllers;

use App\Models\CursosModel;
use CodeIgniter\Controller;

class CursoController extends Controller
{
    protected $cursoModel;

    public function __construct()
    {
        $this->cursoModel = new CursosModel();
    }

    public function index()
    {
        $data['cursos'] = $this->cursoModel->findAll();
        $data['titulo'] = "Listado de cursos";
        return view('cursos/index', $data);
    }
    
    public function create()
    {
        return view('cursos/create');
    }

    public function store()
    {
        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor')
        ];
        $this->cursoModel->insert($data);
        return redirect()->to(base_url('public/cursos'));
    }

    public function edit($id)
    {
        $data['curso'] = $this->cursoModel->find($id);

        if (!$data['curso']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('No se puede encontrar el curso con el ID: ' . $id);
        }

        return view('cursos/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor')
        ];

        $this->cursoModel->update($id, $data);

        return redirect()->to(base_url('public/cursos'));
    }

    public function delete($id)
    {
        $this->cursoModel->delete($id);
        return redirect()->to(base_url('public/cursos'));
    }
}

?>