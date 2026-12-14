<p class="hint">Tournée(s) au meilleur bénéfice (recette − carburant) de chaque jour ; les ex æquo sont tous affichés.</p>
<?= render_table(
    ['jour' => 'Jour', 'tournee' => 'N° tournée', 'moto' => 'Moto', 'livreur' => 'Livreur', 'depot' => 'Dépôt', 'zone' => 'Zone',
     'recette' => 'Recette', 'carburant' => 'Carburant', 'benefice' => 'Bénéfice'],
    $rows,
    ['recette' => 'ar', 'carburant' => 'ar', 'benefice' => 'ar']
) ?>
