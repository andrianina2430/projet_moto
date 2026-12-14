<p class="hint">Bénéfice = recette − carburant.</p>
<?= render_table(
    ['jour' => 'Jour', 'total_recette' => 'Total recette', 'total_carburant' => 'Total carburant', 'total_benefice' => 'Total bénéfice'],
    $rows,
    ['total_recette' => 'ar', 'total_carburant' => 'ar', 'total_benefice' => 'ar']
) ?>
