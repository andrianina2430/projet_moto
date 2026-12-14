<?php
namespace App\Controllers;

use Flight;
use App\Models\ReferentielModel;
use App\Models\TourneeModel;

class TourneeController extends BaseController
{
    public function index(): void
    {
        $this->page('tournees/index', 'Tournées', [
            'tournees' => TourneeModel::dernieres(50),
            'ok'       => $this->query('ok') === '1',
        ]);
    }

    public function create(array $errors = [], array $old = []): void
    {
        $this->page('tournees/form', 'Saisie d\'une tournée', [
            'motos'    => ReferentielModel::motos(),
            'livreurs' => ReferentielModel::livreurs(),
            'depots'   => ReferentielModel::depots(),
            'zones'    => ReferentielModel::zones(),
            'distances' => ReferentielModel::distances(),
            'errors'   => $errors,
            'old'      => $old,
        ]);
    }

    public function store(): void
    {
        $data = $this->post();
        [$ok, $errors] = TourneeModel::creer($data);
        if ($ok) {
            Flight::redirect(url('/tournees?ok=1'));
            return;
        }
        $this->create($errors, $data);
    }
}
