<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Impressora;
use App\Services\AuditService;
use PDOException;

final class ImpressoraController extends Controller
{
    private Impressora $model;

    public function __construct()
    {
        $this->model = new Impressora();
    }

    public function index(): void
    {
        $this->requireAuth('administrador');
        $this->view('impressoras/index', ['impressoras' => $this->model->all()]);
    }

    public function create(): void
    {
        $this->requireAuth('administrador');
        $this->view('impressoras/form', ['impressora' => null]);
    }

    public function store(): void
    {
        $this->persist();
    }

    public function edit(int $id): void
    {
        $this->requireAuth('administrador');
        $printer = $this->model->find($id);
        if (!$printer) {
            $this->redirect('/impressoras');
        }
        $this->view('impressoras/form', ['impressora' => $printer]);
    }

    public function update(int $id): void
    {
        $this->persist($id);
    }

    public function delete(int $id): void
    {
        $this->requireAuth('administrador');
        $this->validateCsrf();
        try {
            $this->model->delete($id);
            (new AuditService())->record('impressora_excluida', 'impressoras', $id);
            Session::flash('sucesso', 'Impressora excluída.');
        } catch (PDOException) {
            Session::flash('erro', 'A impressora possui trabalhos vinculados e não pode ser excluída.');
        }
        $this->redirect('/impressoras');
    }

    private function persist(?int $id = null): void
    {
        $this->requireAuth('administrador');
        $this->validateCsrf();
        $data = [
            'nome' => trim((string) ($_POST['nome'] ?? '')),
            'patrimonio' => trim((string) ($_POST['patrimonio'] ?? '')) ?: null,
            'localizacao' => trim((string) ($_POST['localizacao'] ?? '')),
            'endereco_ip' => trim((string) ($_POST['endereco_ip'] ?? '')),
            'modelo' => trim((string) ($_POST['modelo'] ?? '')) ?: null,
            'status' => in_array($_POST['status'] ?? '', ['ativa', 'manutencao', 'inativa'], true) ? $_POST['status'] : 'ativa',
            'cups_nome' => trim((string) ($_POST['cups_nome'] ?? '')) ?: null,
        ];
        if ($data['nome'] === '' || $data['localizacao'] === '' || ($data['endereco_ip'] && !filter_var($data['endereco_ip'], FILTER_VALIDATE_IP))) {
            Session::flash('erro', 'Informe nome, localização e um endereço IP válido.');
            $this->redirect($id ? "/impressoras/{$id}/editar" : '/impressoras/novo');
        }
        try {
            if ($id) {
                $this->model->update($id, $data);
            } else {
                $id = $this->model->create($data);
            }
            (new AuditService())->record('impressora_salva', 'impressoras', $id);
            Session::flash('sucesso', 'Impressora salva com sucesso.');
            $this->redirect('/impressoras');
        } catch (PDOException) {
            Session::flash('erro', 'Não foi possível salvar a impressora. Verifique patrimônio e IP.');
            $this->redirect($id ? "/impressoras/{$id}/editar" : '/impressoras/novo');
        }
    }
}

