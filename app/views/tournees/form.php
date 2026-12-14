<?php include __DIR__ . '/../partials_errors.php'; ?>
<?php $o = fn($k) => e($old[$k] ?? ''); $sel = fn($k, $id) => ((string) ($old[$k] ?? '') === (string) $id) ? 'selected' : ''; ?>
<form method="post" action="<?= e(url('/tournees')) ?>" class="form">
  <label>Moto
    <select name="moto_id" required>
      <option value="">— choisir —</option>
      <?php foreach ($motos as $m): ?><option value="<?= (int) $m['id'] ?>" <?= $sel('moto_id', $m['id']) ?>><?= e($m['immatriculation']) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Livreur
    <select name="livreur_id" required>
      <option value="">— choisir —</option>
      <?php foreach ($livreurs as $l): ?><option value="<?= (int) $l['id'] ?>" <?= $sel('livreur_id', $l['id']) ?>><?= e($l['libelle']) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Dépôt de départ
    <select name="depot_id" required>
      <option value="">— choisir —</option>
      <?php foreach ($depots as $d): ?><option value="<?= (int) $d['id'] ?>" <?= $sel('depot_id', $d['id']) ?>><?= e($d['nom']) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Zone de livraison
    <select name="zone_id" required>
      <option value="">— choisir —</option>
      <?php foreach ($zones as $z): ?><option value="<?= (int) $z['id'] ?>" <?= $sel('zone_id', $z['id']) ?>><?= e($z['nom']) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Date et heure de début
    <input type="datetime-local" name="debut" value="<?= $o('debut') ?>" required>
  </label>
  <label>Date et heure de fin
    <input type="datetime-local" name="fin" value="<?= $o('fin') ?>" required>
  </label>
  <label>Montant de la recette (frais de livraison encaissés, Ar)
    <input type="number" name="recette" min="0" step="100" value="<?= $o('recette') ?>" required>
  </label>
  <label>Montant du carburant (Ar)
    <input type="number" name="carburant" min="0" step="100" value="<?= $o('carburant') ?>" required>
  </label>
  <button class="btn" type="submit">Enregistrer la tournée</button>
</form>

<h2>Distances connues (aller-retour)</h2>
<?= render_table(['depot' => 'Dépôt', 'zone' => 'Zone', 'km' => 'Distance'], $distances, ['km' => 'km']) ?>
