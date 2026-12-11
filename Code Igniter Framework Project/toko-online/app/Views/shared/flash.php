<?php if ($message = session()->getFlashdata('error')): ?>
    <div class="alert alert-danger mt-3 mb-0" role="alert"><?= esc($message) ?></div>
<?php endif ?>
<?php if ($message = session()->getFlashdata('success')): ?>
    <div class="alert alert-success mt-3 mb-0" role="status"><?= esc($message) ?></div>
<?php endif ?>

