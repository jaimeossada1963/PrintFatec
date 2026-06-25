<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Cota;
use App\Models\Usuario;
use App\Security\Auth;
use App\Services\AuditService;
use PDOException;

final class CotaController extends Controller
{
    private Cota $model;

    public function __construct()
    {
        $this->model = new Cota();
    }

    public function index(): void
    {
        $this->requireAuth();
        $admin = Auth::user()['perfil'] === 'administrador';
        $this->view('cotas/index', ['cotas' => $this->model->all($admin ? null : Auth::id()), 'admin' => $admin]);
    }

    public function create(): void
    {
        $this->requireAuth('administrador');
        $this->view('cotas/form', ['cota' => null, 'professores' => (new Usuario())->professors()]);
    }

    public function store(): void
    {
        $this->persist();
    }

    public function edit(int $id): void
    {
        $this->requireAuth('administrador');
        $quota = $this->model->find($id);
        if (!$quota) {
            $this->redirect('/cotas');
        }
        $this->view('cotas/form', ['cota' => $quota, 'professores' => (new Usuario())->professors()]);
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
            (new AuditService())->record('cota_excluida', 'cotas', $id);
            Session::flash('sucesso', 'Cota excluída.');
        } catch (PDOException) {
            Session::flash('erro', 'A cota possui trabalhos vinculados e não pode ser excluída.');
        }
        $this->redirect('/cotas');
    }

    private function persist(?int $id = null): void
    {
        $this->requireAuth('administrador');
        $this->validateCsrf();
        $data = [
            'usuario_id' => (int) ($_POST['usuario_id'] ?? 0),
            'periodo_inicio' => (string) ($_POST['periodo_inicio'] ?? ''),
            'periodo_fim' => (string) ($_POST['periodo_fim'] ?? ''),
            'quantidade_total' => (int) ($_POST['quantidade_total'] ?? -1),
            'quantidade_utilizada' => (int) ($_POST['quantidade_utilizada'] ?? 0),
            'observacao' => trim((string) ($_POST['observacao'] ?? '')) ?: null,
        ];
        $valid = $data['usuario_id'] > 0 && $data['periodo_inicio'] !== '' && $data['periodo_fim'] >= $data['periodo_inicio']
            && $data['quantidade_total'] >= 0 && $data['quantidade_utilizada'] >= 0
            && $data['quantidade_utilizada'] <= $data['quantidade_total'];
        if (!$valid) {
            Session::flash('erro', 'Confira o período e as quantidades informadas.');
            $this->redirect($id ? "/cotas/{$id}/editar" : '/cotas/novo');
        }
        try {
            if ($id) {
                $this->model->update($id, $data);
            } else {
                $id = $this->model->create($data);
            }
            (new AuditService())->record('cota_salva', 'cotas', $id);
            Session::flash('sucesso', 'Cota salva com sucesso.');
            $this->redirect('/cotas');
        } catch (PDOException) {
            Session::flash('erro', 'Não foi possível salvar. Pode existir uma cota igual para o período.');
            $this->redirect($id ? "/cotas/{$id}/editar" : '/cotas/novo');
        }
    }
}

