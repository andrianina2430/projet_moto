<?php include __DIR__ . '/../partials_errors.php'; ?>
<?php if (!empty($ok)): ?><div class="alert alert-ok">Paramètre enregistré. Les salaires déjà calculés pour des jours antérieurs ne changent pas.</div><?php endif; ?>

<h2>Pourcentages du salaire</h2>
<form method="post" action="<?= e(url('/parametres/taux')) ?>" class="form">
  <label>% si versement ≥ minimum <input type="number" name="taux_haut" min="0" max="100" step="0.01" value="<?= e($old['taux_haut'] ?? ($taux[0]['taux_haut'] ?? 25)) ?>" required></label>
  <label>% si versement &lt; minimum <input type="number" name="taux_bas" min="0" max="100" step="0.01" value="<?= e($old['taux_bas'] ?? ($taux[0]['taux_bas'] ?? 8)) ?>" required></label>
  <label>Applicable à partir du <input type="date" name="date_application" value="<?= e($old['date_application'] ?? today()) ?>" required></label>
  <button class="btn" type="submit">Enregistrer</button>
</form>
<h3>Historique</h3>
<?= render_table(['date_application' => 'Applicable depuis', 'taux_haut' => '% haut', 'taux_bas' => '% bas'], $taux) ?>

<h2>Versement minimum par moto</h2>
<form method="post" action="<?= e(url('/parametres/versement-minimum')) ?>" class="form">
  <label>Moto
    <select name="moto_id" required>
      <option value="">— choisir —</option>
      <?php foreach ($motos as $m): ?><option value="<?= (int) $m['id'] ?>"><?= e($m['immatriculation']) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Montant minimum (Ar) <input type="number" name="montant" min="0" step="1000" required></label>
  <label>Applicable à partir du <input type="date" name="date_application" value="<?= e(today()) ?>" required></label>
  <button class="btn" type="submit">Enregistrer</button>
</form>
<h3>Historique</h3>
<?= render_table(['moto' => 'Moto', 'montant' => 'Montant minimum', 'date_application' => 'Applicable depuis'], $versements, ['montant' => 'ar']) ?>
