<?php if ($msg = flash('success')): ?>
<div class="alert alert-success m-3"><?= e($msg) ?></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
<div class="alert alert-danger m-3"><?= e($msg) ?></div>
<?php endif; ?>
