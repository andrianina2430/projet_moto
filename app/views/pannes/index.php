<?php include __DIR__ . '/../partials_errors.php'; ?>
<?php if (!empty($ok)): ?><div class="alert alert-ok">Panne enregistrée.</div><?php endif; ?>
<form method="post" action="<?= e(url('/pannes')) ?>" class="form">
  <label>Moto
    <select name="moto_id" required>
      <option value="">— choisir —</option>
      <?php foreach ($motos as $m): ?>
        <option value="<?= (int) $m['id'] ?>" <?= ((string) ($old['moto_id'] ?? '') === (string) $m['id']) ? 'selected' : '' ?>><?= e($m['immatriculation']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Début de la panne <input type="date" name="date_debut" value="<?= e($old['date_debut'] ?? '') ?>" required></label>
  <label>Fin de la panne <input type="date" name="date_fin" value="<?= e($old['date_fin'] ?? '') ?>" required></label>
  <button class="btn" type="submit">Enregistrer la panne</button>
</form>
<h2>Pannes enregistrées</h2>
<?= render_table(['moto' => 'Moto', 'date_debut' => 'Début', 'date_fin' => 'Fin', 'jours' => 'Jours'], $pannes) ?>
