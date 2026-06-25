<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\SolicitacaoCota;
use App\Security\Auth;
use App\Services\AuditService;

final class SolicitacaoController extends Controller
{
    public function index(): void
    {
        $this->requireAuth('professor');
        $this->view('solicitacoes/index', [
            'solicitacoes' => (new SolicitacaoCota())->allForUser((int) Auth::id()),
        ]);
    }

    public function store(): void
    {
        $this->requireAuth('professor');
        $this->validateCsrf();
        $quantity = (int) ($_POST['quantidade'] ?? 0);
        $reason = trim((string) ($_POST['justificativa'] ?? ''));
        if ($quantity < 1 || mb_strlen($reason) < 10) {
            Session::flash('erro', 'Informe uma quantidade e uma justificativa com ao menos 10 caracteres.');
            $this->redirect('/solicitacoes');
        }
        $id = (new SolicitacaoCota())->create((int) Auth::id(), $quantity, $reason);
        (new AuditService())->record('solicitacao_cota_criada', 'solicitacoes_cota', $id);
        Session::flash('sucesso', 'Solicitação enviada.');
        $this->redirect('/solicitacoes');
    }
}
