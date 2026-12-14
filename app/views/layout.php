<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Livraison moto') ?> — Coopérative moto</title>
  <link rel="stylesheet" href="<?= e(url('/css/style.css')) ?>">
</head>
<body>
<header>
  <a class="logo" href="<?= e(url('/')) ?>">🏍️ Coopérative moto</a>
  <nav>
    <details>
      <summary>Tournées</summary>
      <a href="<?= e(url('/tournees')) ?>">Liste des tournées</a>
      <a href="<?= e(url('/tournees/nouvelle')) ?>">Saisir une tournée</a>
    </details>
    <details>
      <summary>Bénéfices</summary>
      <a href="<?= e(url('/rapports/liste-journaliere')) ?>">Liste journalière</a>
      <a href="<?= e(url('/rapports/benefice-moto')) ?>">Par moto</a>
      <a href="<?= e(url('/rapports/benefice-jour')) ?>">Par jour</a>
      <a href="<?= e(url('/rapports/tournees-rentables')) ?>">Tournées rentables</a>
    </details>
    <details>
      <summary>Pannes</summary>
      <a href="<?= e(url('/pannes')) ?>">Saisie / liste</a>
      <a href="<?= e(url('/pannes/disponibles')) ?>">Motos disponibles</a>
      <a href="<?= e(url('/pannes/taux')) ?>">Taux de pannes</a>
    </details>
    <details>
      <summary>Salaires</summary>
      <a href="<?= e(url('/salaires')) ?>">Salaire journalier</a>
      <a href="<?= e(url('/parametres')) ?>">Paramètres</a>
    </details>
  </nav>
</header>
<main>
  <h1><?= e($title ?? '') ?></h1>
  <?= $content ?>
</main>
</body>
</html>
