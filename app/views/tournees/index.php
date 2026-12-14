<?php if (!empty($ok)): ?><div class="alert alert-ok">Tournée enregistrée.</div><?php endif; ?>
<p><a class="btn" href="<?= e(url('/tournees/nouvelle')) ?>">+ Nouvelle tournée</a></p>
<p class="hint">50 dernières tournées.</p>
<?= render_table(
    ['id' => 'N°', 'debut' => 'Début', 'fin' => 'Fin', 'moto' => 'Moto', 'livreur' => 'Livreur',
     'depot' => 'Dépôt', 'zone' => 'Zone', 'km' => 'Km', 'recette' => 'Recette', 'carburant' => 'Carburant', 'benefice' => 'Bénéfice'],
    $tournees,
    ['km' => 'km', 'recette' => 'ar', 'carburant' => 'ar', 'benefice' => 'ar']
) ?>
