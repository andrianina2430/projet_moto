<form method="get" class="inline">
  <label>Jour <input type="date" name="date" value="<?= e($jour ?? '') ?>"></label>
  <button class="btn" type="submit">Filtrer</button>
  <a href="<?= e(url('/rapports/liste-journaliere')) ?>">Tout afficher</a>
</form>
<?= render_table(
    ['jour' => 'Jour', 'moto' => 'Moto', 'livreur' => 'Livreur', 'kilometres_effectues' => 'Kilomètres effectués',
     'montant_recette' => 'Montant recette', 'montant_carburant' => 'Montant carburant'],
    $rows,
    ['kilometres_effectues' => 'km', 'montant_recette' => 'ar', 'montant_carburant' => 'ar']
) ?>
