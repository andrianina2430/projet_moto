<?php if (!empty($errors)): ?>
  <div class="alert alert-err"><ul>
    <?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?>
  </ul></div>
<?php endif; ?>
