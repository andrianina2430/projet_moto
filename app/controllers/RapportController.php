<?php
namespace App\Controllers;

use App\Models\RapportModel;

class RapportController extends BaseController
{
    public function listeJournaliere(): void
    {
        $jour = $this->dateValide($this->query('date'));
        $this->page('rapports/liste_jour', 'Liste journalière motos / livreurs', [
            'jour' => $jour,
            'rows' => RapportModel::listeJournaliere($jour),
        ]);
    }

    public function beneficeMoto(): void
    {
        $this->page('rapports/benefice_moto', 'Bénéfice par moto', [
            'rows' => RapportModel::beneficeParMoto(),
        ]);
    }

    public function beneficeJour(): void
    {
        $this->page('rapports/benefice_jour', 'Bénéfice par jour', [
            'rows' => RapportModel::beneficeParJour(),
        ]);
    }

    public function tourneesRentables(): void
    {
        $this->page('rapports/rentables', 'Tournées les plus rentables par jour', [
            'rows' => RapportModel::tourneesRentables(),
        ]);
    }
}
