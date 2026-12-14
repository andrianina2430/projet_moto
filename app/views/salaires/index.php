<form method="get" class="inline">
  <label>Jour <input type="date" name="date" value="<?= e($jour ?? '') ?>"></label>
  <button class="btn" type="submit">Filtrer</button>
  <a href="<?= e(url('/salaires')) ?>">Tout afficher</a>
</form>
<p class="hint">Versement du jour = total des recettes de la moto. Salaire = taux haut si versement ≥ minimum, sinon taux bas (valeurs en vigueur ce jour-là).</p>
<?= render_table(
    ['jour' => 'Jour', 'livreur' => 'Livreur', 'moto' => 'Moto', 'versement' => 'Versement',
     'versement_minimum' => 'Versement minimum', 'taux_pct' => 'Taux appliqué', 'salaire' => 'Salaire'],
    $rows,
    ['versement' => 'ar', 'versement_minimum' => 'ar', 'taux_pct' => 'pct', 'salaire' => 'ar']
) ?>
