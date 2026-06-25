<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Usuario;
use App\Security\Auth;
use App\Services\AuditService;
use PDOException;

final class UsuarioController extends Controller
{
    private Usuario $model;

    public function __construct()
    {
        $this->model = new Usuario();
    }

    public function index(): void
    {
        $this->requireAuth('administrador');
        $this->view('usuarios/index', ['usuarios' => $this->model->all()]);
    }

    public function create(): void
    {
        $this->requireAuth('administrador');
        $this->view('usuarios/form', ['usuario' => null, 'perfis' => $this->model->profiles()]);
    }

    public function store(): void
    {
        $this->requireAuth('administrador');
        $this->validateCsrf();
        $data = $this->data();
        if (!$this->valid($data, true)) {
            $this->redirect('/usuarios/novo');
        }
        try {
            $id = $this->model->create($data);
            (new AuditService())->record('usuario_criado', 'usuarios', $id);
            Session::flash('sucesso', 'Usuário criado com sucesso.');
            $this->redirect('/usuarios');
        } catch (PDOException) {
            Session::flash('erro', 'Não foi possível salvar. Verifique se o e-mail já está em uso.');
            $this->redirect('/usuarios/novo');
        }
    }

    public function edit(int $id): void
    {
        $this->requireAuth('administrador');
        $user = $this->model->find($id);
        if (!$user) {
            $this->redirect('/usuarios');
        }
        $this->view('usuarios/form', ['usuario' => $user, 'perfis' => $this->model->profiles()]);
    }

    public function update(int $id): void
    {
        $this->requireAuth('administrador');
        $this->validateCsrf();
        $data = $this->data();
        if (!$this->valid($data, false)) {
            $this->redirect("/usuarios/{$id}/editar");
        }
        try {
            $this->model->update($id, $data);
            (new AuditService())->record('usuario_atualizado', 'usuarios', $id);
            Session::flash('sucesso', 'Usuário atualizado.');
            $this->redirect('/usuarios');
        } catch (PDOException) {
            Session::flash('erro', 'Não foi possível atualizar o usuário.');
            $this->redirect("/usuarios/{$id}/editar");
        }
    }

    public function delete(int $id): void
    {
        $this->requireAuth('administrador');
        $this->validateCsrf();
        if ($id === Auth::id()) {
            Session::flash('erro', 'Você não pode excluir o próprio usuário.');
            $this->redirect('/usuarios');
        }
        try {
            $this->model->delete($id);
            (new AuditService())->record('usuario_excluido', 'usuarios', $id);
            Session::flash('sucesso', 'Usuário excluído.');
        } catch (PDOException) {
            Session::flash('erro', 'O usuário possui registros vinculados e não pode ser excluído.');
        }
        $this->redirect('/usuarios');
    }

    private function data(): array
    {
        return [
            'perfil_id' => (int) ($_POST['perfil_id'] ?? 0),
            'nome' => trim((string) ($_POST['nome'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'senha' => (string) ($_POST['senha'] ?? ''),
            'ativo' => isset($_POST['ativo']) ? 1 : 0,
        ];
    }

    private function valid(array $data, bool $passwordRequired): bool
    {
        $valid = $data['perfil_id'] > 0
            && mb_strlen($data['nome']) >= 3
            && filter_var($data['email'], FILTER_VALIDATE_EMAIL)
            && (!$passwordRequired || mb_strlen($data['senha']) >= 8)
            && ($data['senha'] === '' || mb_strlen($data['senha']) >= 8);
        if (!$valid) {
            Session::flash('erro', 'Preencha os campos corretamente. A senha deve ter ao menos 8 caracteres.');
        }
        return (bool) $valid;
    }
}
