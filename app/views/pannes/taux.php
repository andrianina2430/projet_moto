<p class="hint">Taux = jours de panne du mois ÷ <?= (int) $jours ?> jours de travail × 100. Une panne à cheval sur deux mois est répartie sur chaque mois.</p>
<?= render_table(
    ['mois' => 'Mois', 'moto' => 'Moto', 'jours_panne' => 'Jours de panne', 'taux_panne_pct' => 'Taux de pannes'],
    $rows,
    ['taux_panne_pct' => 'pct']
) ?>
