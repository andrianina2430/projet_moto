<?php
namespace App\Controllers;

use Flight;
use App\Models\ReferentielModel;
use App\Models\SalaireModel;

class SalaireController extends BaseController
{
    public function index(): void
    {
        $jour = $this->dateValide($this->query('date'));
        $this->page('salaires/index', 'Salaire journalier des livreurs', [
            'jour' => $jour,
            'rows' => SalaireModel::journalier($jour),
        ]);
    }

    public function parametres(array $errors = [], array $old = []): void
    {
        $taux = SalaireModel::historiqueTaux();
        $this->page('parametres/index', 'Paramètres du salaire', [
            'motos'       => ReferentielModel::motos(),
            'taux'        => $taux,
            'versements'  => SalaireModel::historiqueVersements(),
            'errors'      => $errors,
            'old'         => $old,
            'ok'          => $this->query('ok') === '1',
        ]);
    }

    public function storeTaux(): void
    {
        $data = $this->post();
        [$ok, $errors] = SalaireModel::ajouterTaux($data);
        if ($ok) {
            Flight::redirect(url('/parametres?ok=1'));
            return;
        }
        $this->parametres($errors, $data);
    }

    public function storeVersementMinimum(): void
    {
        $data = $this->post();
        [$ok, $errors] = SalaireModel::ajouterVersementMinimum($data);
        if ($ok) {
            Flight::redirect(url('/parametres?ok=1'));
            return;
        }
        $this->parametres($errors, $data);
    }
}
