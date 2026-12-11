<?php $pager->setSurroundCount(2); ?>
<nav aria-label="Halaman data akademik">
    <ul class="pagination pagination-sm mb-0">
        <?php if ($pager->hasPreviousPage()): ?>
            <li class="page-item"><a class="page-link" href="<?= esc($pager->getPreviousPage(), 'attr') ?>">Sebelumnya</a></li>
        <?php endif ?>
        <?php foreach ($pager->links() as $link): ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <?php if ($link['active']): ?>
                    <span class="page-link" aria-current="page"><?= esc($link['title']) ?></span>
                <?php else: ?>
                    <a class="page-link" href="<?= esc($link['uri'], 'attr') ?>"><?= esc($link['title']) ?></a>
                <?php endif ?>
            </li>
        <?php endforeach ?>
        <?php if ($pager->hasNextPage()): ?>
            <li class="page-item"><a class="page-link" href="<?= esc($pager->getNextPage(), 'attr') ?>">Berikutnya</a></li>
        <?php endif ?>
    </ul>
</nav>
