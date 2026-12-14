<form method="get" class="inline">
  <label>Date <input type="date" name="date" value="<?= e($date) ?>" required></label>
  <button class="btn" type="submit">Afficher</button>
</form>
<h2>Motos disponibles le <?= e($date) ?></h2>
<?= render_table(['immatriculation' => 'Moto', 'modele' => 'Modèle'], $rows) ?>
